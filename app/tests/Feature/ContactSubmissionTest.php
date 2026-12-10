<?php

use App\Enums\LeadStatus;
use App\Mail\ContactSubmissionReceived;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('user can submit contact form', function () {
    $response = $this->post(route('contact.store'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'message' => 'This is a test message for contact form submission.',
    ]);

    $response->assertRedirect(route('contact'));
    $response->assertSessionHas('success');

    expect(ContactSubmission::count())->toBe(1);
    expect(ContactSubmission::first()->name)->toBe('John Doe');
    expect(ContactSubmission::first()->email)->toBe('john@example.com');
});

test('contact submission sends the notification email', function () {
    Mail::fake();

    $this->post(route('contact.store'), [
        'name' => 'Mail Check',
        'email' => 'mail@example.com',
        'message' => 'Please confirm the notification email is sent.',
    ]);

    Mail::assertSent(ContactSubmissionReceived::class, function (ContactSubmissionReceived $mail) {
        return $mail->hasTo(config('mail.from.address'));
    });
});

test('contact form requires valid name and email', function () {
    $response = $this->post(route('contact.store'), [
        'name' => '',
        'email' => 'invalid-email',
        'message' => 'Test message',
    ]);

    $response->assertSessionHasErrors(['name', 'email']);
});

test('contact message must be at least 10 characters', function () {
    $response = $this->post(route('contact.store'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'message' => 'short',
    ]);

    $response->assertSessionHasErrors(['message']);
});

test('honeypot blocks submission but pretends success', function () {
    $response = $this->from(route('contact'))->post(route('contact.store'), [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'message' => 'Spam message',
        'website' => 'http://spam.com',
    ]);

    $response->assertRedirect(route('contact'));
    $response->assertSessionHas('success');
    expect(ContactSubmission::where('email', 'bot@example.com')->count())->toBe(0);
});

test('it persists all contact fields including source page', function () {
    $response = $this->from(route('services'))->post(route('contact.store'), [
        'name' => 'Real User',
        'email' => 'user@example.com',
        'phone' => '0812345678',
        'company' => 'Acme Corp',
        'service_interest' => 'Project Financing',
        'message' => 'I need funding for my factory.',
    ]);

    $response->assertRedirect(route('contact'));
    $submission = ContactSubmission::where('email', 'user@example.com')->first();
    expect($submission)->not->toBeNull();
    expect($submission->phone)->toBe('0812345678');
    expect($submission->company)->toBe('Acme Corp');
    expect($submission->service_interest)->toBe('Project Financing');
    expect($submission->source_page)->toContain('services');
});

test('contact page exposes ContactPage JSON-LD and form fields', function () {
    $response = $this->get(route('contact'))->assertOk();

    $response->assertSee('"@type":"ContactPage"', false)
        ->assertSee('info@quananta.com')
        ->assertSee('name="name"', false)
        ->assertSee('name="website"', false)
        ->assertSee('name="service_interest"', false);
});

test('contact validation is localized', function () {
    $response = $this->post('/en/contact', [
        'name' => '',
        'email' => 'bad',
        'message' => '',
    ]);

    $response->assertSessionHasErrors([
        'name' => 'Name is required.',
        'email' => 'Invalid email format.',
        'message' => 'Message is required.',
    ]);
});

test('contact submission is stored with NEW status', function () {
    $submission = ContactSubmission::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'message' => 'This is another test message.',
        'status' => LeadStatus::NEW->value,
    ]);

    expect($submission->status->value)->toBe('new');
});
