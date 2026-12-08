/**
 * Consent-aware GA4 loader and custom event bridge.
 *
 * Nothing is sent to Google until the visitor accepts. The consent decision is
 * stored in localStorage; a decline is remembered as firmly as an accept.
 * Events fired before a decision are queued in memory and only flushed after
 * consent is granted, so a visitor who declines never sends anything.
 */

export const CONSENT_KEY = 'quananta_analytics_consent';
export const CONSENT_GRANTED = 'granted';
export const CONSENT_DENIED = 'denied';

const GOOGLE_TAG_URL = 'https://www.googletagmanager.com/gtag/js?id=';

function parseJson(value) {
    if (!value) {
        return {};
    }

    try {
        const parsed = JSON.parse(value);

        return parsed && typeof parsed === 'object' ? parsed : {};
    } catch {
        return {};
    }
}

/**
 * Initialise analytics if the current page rendered a GA config block.
 *
 * @returns {object|null} controller exposing track() for programmatic events
 */
export function initAnalytics(doc = document, win = window) {
    const configElement = doc.getElementById('ga-config');

    if (!configElement) {
        return null;
    }

    const config = parseJson(configElement.textContent);
    const measurementId = config.measurement_id;

    if (!measurementId) {
        return null;
    }

    const state = {
        measurementId,
        decision: null,
        loaded: false,
        queue: [],
    };

    const banner = doc.getElementById('analytics-consent');
    const acceptButton = doc.getElementById('analytics-consent-accept');
    const declineButton = doc.getElementById('analytics-consent-decline');

    const push = (name, params = {}) => {
        if (!state.loaded) {
            state.queue.push({ name, params });

            return;
        }

        win.dataLayer.push({
            event: name,
            ...params,
        });
    };

    const track = (name, params = {}) => {
        if (!name) {
            return;
        }

        if (state.decision === CONSENT_DENIED) {
            return;
        }

        push(name, params);
    };

    const loadGoogleAnalytics = () => {
        if (state.loaded) {
            return;
        }

        state.loaded = true;
        win.dataLayer = win.dataLayer || [];
        win.gtag =
            win.gtag ||
            function gtag() {
                win.dataLayer.push(arguments);
            };

        win.gtag('js', new Date());
        // GA4 anonymises IPs by default; the legacy flag was removed.
        win.gtag('config', state.measurementId);

        const script = doc.createElement('script');
        script.async = true;
        script.src = `${GOOGLE_TAG_URL}${encodeURIComponent(state.measurementId)}`;
        doc.head.appendChild(script);

        state.queue.forEach(({ name, params }) => {
            win.dataLayer.push({ event: name, ...params });
        });
        state.queue = [];
    };

    const hideBanner = () => {
        if (banner) {
            banner.hidden = true;
        }
    };

    const decide = (decision) => {
        state.decision = decision;

        try {
            win.localStorage.setItem(CONSENT_KEY, decision);
        } catch {
            // Private mode or blocked storage: honour the choice for this page.
        }

        hideBanner();

        if (decision === CONSENT_GRANTED) {
            loadGoogleAnalytics();
        } else {
            state.queue = [];
        }
    };

    const storedDecision = (() => {
        try {
            return win.localStorage.getItem(CONSENT_KEY);
        } catch {
            return null;
        }
    })();

    if (storedDecision === CONSENT_GRANTED || storedDecision === CONSENT_DENIED) {
        state.decision = storedDecision;

        if (storedDecision === CONSENT_GRANTED) {
            loadGoogleAnalytics();
        }
    } else if (banner) {
        banner.hidden = false;

        if (acceptButton) {
            acceptButton.addEventListener('click', () => decide(CONSENT_GRANTED));
        }

        if (declineButton) {
            declineButton.addEventListener('click', () => decide(CONSENT_DENIED));
        }
    }

    doc.addEventListener('click', (event) => {
        const target = event.target?.closest?.('[data-ga-event]') ?? null;

        if (!target) {
            return;
        }

        track(target.dataset.gaEvent, parseJson(target.dataset.gaParams));
    });

    doc.addEventListener('submit', (event) => {
        const form = event.target?.closest?.('form[data-ga-event]') ?? null;

        if (!form) {
            return;
        }

        track(form.dataset.gaEvent, {
            form_id: form.id || undefined,
            ...parseJson(form.dataset.gaParams),
        });
    });

    if (doc.body) {
        const pageEvent = doc.body.dataset.gaEventOnload;

        if (pageEvent) {
            track(pageEvent, parseJson(doc.body.dataset.gaEventParams));
        }
    }

    return {
        track,
        get decision() {
            return state.decision;
        },
        get loaded() {
            return state.loaded;
        },
    };
}
