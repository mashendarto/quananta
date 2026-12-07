<?php

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Accessibility guards for the interactive surfaces: the contact form, the
 * language switcher, and the navigation landmarks.
 *
 * These are the parts of Task 3.3 that axe-core alone cannot protect: axe checks
 * that a label exists, not that an error message is announced when the field it
 * belongs to receives focus, and it cannot judge whether a link's accessible
 * name contains the text a sighted user reads.
 */
test('the contact form associates each error with its field', function () {
    $this->from(route('contact'))->post(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'message' => 'short',
    ])->assertSessionHasErrors(['name', 'email', 'message']);

    $html = $this->get(route('contact'))->assertOk()->getContent();

    // The visible error paragraph must be the one a screen reader reads when the
    // field is focused, and the field must say it is invalid.
    expect($html)
        ->toContain('id="name-error"')
        ->toContain('aria-describedby="name-error"')
        ->toContain('id="email-error"')
        ->toContain('aria-describedby="email-error"')
        ->toContain('id="message-error"')
        ->toContain('aria-describedby="message-error"')
        ->toContain('aria-invalid="true"');
});

test('a failed submission announces an error summary', function () {
    $this->from(route('contact'))->post(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'message' => 'short',
    ]);

    $html = $this->get(route('contact'))->assertOk()->getContent();

    expect($html)
        ->toContain('role="alert"')
        ->toContain(__('site.a11y.error_summary'));
});

test('required fields are marked for screen readers, not only with an asterisk', function () {
    $html = $this->get(route('contact'))->assertOk()->getContent();

    // The red asterisk is decorative; the word itself has to reach the
    // accessibility tree or a screen reader user is never told the field is
    // required.
    expect($html)
        ->toContain('aria-hidden="true">*</span>')
        ->toContain('('.__('site.a11y.required').')');
});

test('every icon on the contact page is hidden from assistive tech', function () {
    $html = $this->get(route('contact'))->assertOk()->getContent();

    preg_match_all('/<svg\b[^>]*>/', $html, $matches);

    expect($matches[0])->not->toBeEmpty();

    foreach ($matches[0] as $tag) {
        // The info icons sit next to a text label; announcing them again only
        // adds noise. Any icon that ever carries meaning must get a title or an
        // aria-label instead of being left unlabelled.
        expect($tag)->toContain('aria-hidden="true"');
    }
});

test('the language switcher names the language without breaking label-in-name', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    // WCAG 2.5.3: the accessible name must contain the visible text. "ID" is
    // visible, so it has to appear in the label; a bare aria-label="Bahasa
    // Indonesia" fails the check even though it is more descriptive.
    expect($html)
        ->toContain('aria-label="ID — Bahasa Indonesia"')
        ->toContain('aria-label="EN — English"')
        ->toContain('aria-current="true"')
        ->not->toContain('aria-current="locale"');
});

test('navigation marks the current page for both layouts', function () {
    $home = $this->get(route('home'))->assertOk()->getContent();

    // Desktop and mobile navigation both render, so the marker appears twice.
    expect(substr_count($home, 'aria-current="page"'))->toBe(2);

    $service = Service::factory()->published()->create();
    $services = $this->get(route('services'))->assertOk()->getContent();

    expect($services)->toContain('aria-current="page"');

    // A detail page belongs to its listing: /service/{slug} must still mark
    // "Services" as current.
    $detail = $this->get(route('services.show', $service))->assertOk()->getContent();

    expect($detail)->toContain('aria-current="page"');
});

test('the two navigation landmarks have distinct names', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    // Two <nav> elements with the same accessible name make "navigate to
    // navigation" ambiguous in a screen reader's landmark list, so the mobile
    // one is named separately.
    preg_match_all('/<nav\b[^>]*aria-label="([^"]+)"/', $html, $matches);

    expect($matches[1])->toHaveCount(2)
        ->and(array_unique($matches[1]))->toHaveCount(2)
        ->and($matches[1])->toContain(__('site.a11y.main_navigation'))
        ->and($matches[1])->toContain(__('site.a11y.main_navigation_mobile'));
});

test('the skip link targets the main landmark', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)
        ->toContain('class="skip-link"')
        ->toContain('href="#main"')
        ->toContain('<main id="main"')
        ->toContain('tabindex="-1"');
});
