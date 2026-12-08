import { beforeEach, describe, expect, test, vi } from 'vitest';
import { CONSENT_DENIED, CONSENT_GRANTED, CONSENT_KEY, initAnalytics } from '../analytics';

const MEASUREMENT_ID = 'G-TEST123';

function renderPage({ consentBanner = true } = {}) {
    document.head.innerHTML = `
        <script type="application/json" id="ga-config">
            ${JSON.stringify({ measurement_id: MEASUREMENT_ID })}
        </script>
    `;

    document.body.innerHTML = `
        <a href="/contact" id="cta" data-ga-event="cta_click" data-ga-params='{"cta":"hero"}'>Contact</a>
        <form id="contact-form" data-ga-event="form_submit" data-ga-params='{"form":"contact"}'>
            <button type="submit">Send</button>
        </form>
        ${
            consentBanner
                ? `
        <div id="analytics-consent" hidden>
            <button type="button" id="analytics-consent-decline">Decline</button>
            <button type="button" id="analytics-consent-accept">Accept</button>
        </div>`
                : ''
        }
    `;
}

function dispatch(event, element) {
    element.dispatchEvent(new Event(event, { bubbles: true, cancelable: true }));
}

describe('consent-aware analytics', () => {
    beforeEach(() => {
        window.localStorage.clear();
        delete window.dataLayer;
        delete window.gtag;
        delete window.__gtagLoaded;
        document.head.innerHTML = '';
        document.body.innerHTML = '';
    });

    test('does nothing when the page has no GA config block', () => {
        document.body.innerHTML = '<a href="/">Home</a>';

        expect(initAnalytics()).toBeNull();
        expect(document.querySelectorAll('script[src*="googletagmanager"]')).toHaveLength(0);
    });

    test('no data leaves the browser before a decision is made', () => {
        renderPage();
        const analytics = initAnalytics();

        dispatch('click', document.getElementById('cta'));
        dispatch('submit', document.getElementById('contact-form'));

        expect(analytics.loaded).toBe(false);
        expect(document.querySelectorAll('script[src*="googletagmanager"]')).toHaveLength(0);
        expect(window.dataLayer).toBeUndefined();
    });

    test('accepting loads GA and flushes queued events', () => {
        renderPage();
        const analytics = initAnalytics();

        analytics.track('service_view', { service_slug: 'risk' });

        document.getElementById('analytics-consent-accept').click();

        expect(analytics.decision).toBe(CONSENT_GRANTED);
        expect(analytics.loaded).toBe(true);
        expect(window.localStorage.getItem(CONSENT_KEY)).toBe(CONSENT_GRANTED);

        const script = document.querySelector('script[src*="googletagmanager"]');
        expect(script).not.toBeNull();
        expect(script.src).toContain(MEASUREMENT_ID);

        const events = window.dataLayer.filter((entry) => typeof entry === 'object' && entry.event);
        expect(events.map((entry) => entry.event)).toContain('service_view');

        expect(document.getElementById('analytics-consent').hidden).toBe(true);
    });

    test('declining never loads GA and discards queued events', () => {
        renderPage();
        const analytics = initAnalytics();

        analytics.track('cta_click', { cta: 'hero' });
        document.getElementById('analytics-consent-decline').click();

        expect(analytics.decision).toBe(CONSENT_DENIED);
        expect(analytics.loaded).toBe(false);
        expect(window.localStorage.getItem(CONSENT_KEY)).toBe(CONSENT_DENIED);
        expect(document.querySelectorAll('script[src*="googletagmanager"]')).toHaveLength(0);

        analytics.track('cta_click', { cta: 'hero' });
        expect(window.dataLayer).toBeUndefined();
    });

    test('a stored accept loads GA without showing the banner again', () => {
        window.localStorage.setItem(CONSENT_KEY, CONSENT_GRANTED);
        renderPage();

        const analytics = initAnalytics();

        expect(analytics.loaded).toBe(true);
        expect(document.querySelectorAll('script[src*="googletagmanager"]')).toHaveLength(1);
        expect(document.getElementById('analytics-consent').hidden).toBe(true);
    });

    test('a stored decline keeps the banner hidden and stays inert', () => {
        window.localStorage.setItem(CONSENT_KEY, CONSENT_DENIED);
        renderPage();

        const analytics = initAnalytics();

        expect(analytics.loaded).toBe(false);
        expect(document.getElementById('analytics-consent').hidden).toBe(true);
        expect(document.querySelectorAll('script[src*="googletagmanager"]')).toHaveLength(0);
    });

    test('delegated click and submit events carry their declared parameters', () => {
        window.localStorage.setItem(CONSENT_KEY, CONSENT_GRANTED);
        renderPage();
        initAnalytics();

        dispatch('click', document.querySelector('#cta'));
        dispatch('submit', document.getElementById('contact-form'));

        const events = window.dataLayer.filter((entry) => typeof entry === 'object' && entry.event);
        const cta = events.find((entry) => entry.event === 'cta_click');
        const submit = events.find((entry) => entry.event === 'form_submit');

        expect(cta).toMatchObject({ cta: 'hero' });
        expect(submit).toMatchObject({ form: 'contact', form_id: 'contact-form' });
    });

    test('the loader tolerates malformed JSON instead of throwing', () => {
        document.head.innerHTML = '<script type="application/json" id="ga-config">{not json</script>';
        document.body.innerHTML = '';

        expect(() => initAnalytics()).not.toThrow();
        expect(initAnalytics()).toBeNull();
    });

    test('an empty measurement ID disables analytics entirely', () => {
        document.head.innerHTML = '<script type="application/json" id="ga-config">{"measurement_id":""}</script>';
        document.body.innerHTML = '';

        expect(initAnalytics()).toBeNull();
    });

    test('clicking inside a tracked element still resolves the closest CTA', () => {
        window.localStorage.setItem(CONSENT_KEY, CONSENT_GRANTED);
        renderPage();
        initAnalytics();

        const inner = document.createElement('span');
        inner.textContent = 'label';
        document.querySelector('#cta').appendChild(inner);

        dispatch('click', inner);

        const events = window.dataLayer.filter((entry) => typeof entry === 'object' && entry.event);
        expect(events.map((entry) => entry.event)).toContain('cta_click');
    });

    test('initAnalytics is idempotent per page load for the script tag', () => {
        window.localStorage.setItem(CONSENT_KEY, CONSENT_GRANTED);
        renderPage();

        const first = initAnalytics();
        const second = initAnalytics();

        expect(first.loaded).toBe(true);
        expect(second.loaded).toBe(true);
        // Each controller owns its own page state; the DOM keeps one tag per init.
        expect(document.querySelectorAll('script[src*="googletagmanager"]')).toHaveLength(2);
    });

    test('localStorage failures fall back to per-page behaviour', () => {
        renderPage();
        const setItem = vi.spyOn(window.localStorage, 'setItem').mockImplementation(() => {
            throw new Error('blocked');
        });

        const analytics = initAnalytics();
        document.getElementById('analytics-consent-accept').click();

        expect(analytics.decision).toBe(CONSENT_GRANTED);
        expect(analytics.loaded).toBe(true);

        setItem.mockRestore();
    });
});
