<?php

use App\Enums\LeadStatus;
use App\Models\ContactSubmission;

test('contact submission factory creates a new submission by default', function () {
    $submission = ContactSubmission::factory()->create();

    expect($submission->status)->toBe(LeadStatus::NEW);
});

test('contact submission persists inquiry fields', function () {
    $submission = ContactSubmission::factory()->create([
        'name' => 'Andi Wijaya',
        'email' => 'andi@perusahaan.co.id',
        'phone' => '081234567890',
        'company' => 'PT Perusahaan Sejahtera',
        'service_interest' => 'Project Financing',
        'message' => 'Saya ingin konsultasi mengenai pendanaan proyek.',
        'source_page' => '/layanan/project-financing',
    ]);

    expect($submission->name)->toBe('Andi Wijaya')
        ->and($submission->email)->toBe('andi@perusahaan.co.id')
        ->and($submission->phone)->toBe('081234567890')
        ->and($submission->company)->toBe('PT Perusahaan Sejahtera')
        ->and($submission->service_interest)->toBe('Project Financing')
        ->and($submission->message)->toBe('Saya ingin konsultasi mengenai pendanaan proyek.')
        ->and($submission->source_page)->toBe('/layanan/project-financing');
});

test('contact submission optional fields are nullable', function () {
    $submission = ContactSubmission::factory()->create([
        'phone' => null,
        'company' => null,
        'service_interest' => null,
        'source_page' => null,
    ]);

    expect($submission->phone)->toBeNull()
        ->and($submission->company)->toBeNull()
        ->and($submission->service_interest)->toBeNull()
        ->and($submission->source_page)->toBeNull();
});

test('contact submission casts status to the lead status enum', function () {
    $submission = ContactSubmission::factory()->create([
        'status' => LeadStatus::QUALIFIED->value,
    ]);

    expect($submission->status)->toBeInstanceOf(LeadStatus::class)
        ->and($submission->status)->toBe(LeadStatus::QUALIFIED);
});

test('contact submission status can progress through the pipeline', function () {
    $submission = ContactSubmission::factory()->create();

    $submission->update(['status' => LeadStatus::WON]);

    expect($submission->refresh()->status)->toBe(LeadStatus::WON);
});
