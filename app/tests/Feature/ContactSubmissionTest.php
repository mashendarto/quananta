<?php

use App\Enums\LeadStatus;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;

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

test('contact submission is stored with NEW status', function () {
    $submission = ContactSubmission::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'message' => 'This is another test message.',
        'status' => LeadStatus::NEW->value,
    ]);

    expect($submission->status->value)->toBe('new');
});
