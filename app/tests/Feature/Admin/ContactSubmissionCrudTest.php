<?php

use App\Enums\LeadStatus;
use App\Models\ContactSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('admin can view contact submissions index', function () {
    ContactSubmission::factory()->count(3)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.contact-submissions.index'))
        ->assertOk()
        ->assertSee('Daftar Pemuasan');
});

test('admin can view contact submission show page', function () {
    $submission = ContactSubmission::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.contact-submissions.show', $submission))
        ->assertOk()
        ->assertSee($submission->name);
});

test('admin can update contact submission status', function () {
    $submission = ContactSubmission::factory()->create(['status' => LeadStatus::NEW]);

    $this->actingAs($this->admin)
        ->put(route('admin.contact-submissions.update', $submission), [
            'status' => LeadStatus::QUALIFIED->value,
            'notes' => 'Catatan internal untuk tim sales',
            'assigned_to' => $this->admin->id,
        ])
        ->assertRedirect(route('admin.contact-submissions.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('contact_submissions', [
        'id' => $submission->id,
        'status' => LeadStatus::QUALIFIED->value,
        'notes' => 'Catatan internal untuk tim sales',
    ]);

    $this->assertEquals($this->admin->id, $submission->refresh()->assigned_to);
});

test('admin can update contact submission with empty assigned_to', function () {
    $submission = ContactSubmission::factory()->create(['assigned_to' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->put(route('admin.contact-submissions.update', $submission), [
            'status' => LeadStatus::WON->value,
            'assigned_to' => null,
        ])
        ->assertRedirect(route('admin.contact-submissions.index'))
        ->assertSessionHas('success');

    $submission->refresh();
    $this->assertEquals(LeadStatus::WON, $submission->status);
    $this->assertNull($submission->assigned_to);
});

test('admin can view contact submission edit page', function () {
    $submission = ContactSubmission::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.contact-submissions.edit', $submission))
        ->assertOk()
        ->assertSee('Simpan Perubahan');
});

test('admin cannot create contact submission via admin', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.contact-submissions.create'))
        ->assertNotFound();
});

test('admin can delete contact submission', function () {
    $submission = ContactSubmission::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.contact-submissions.destroy', $submission))
        ->assertRedirect(route('admin.contact-submissions.index'));

    $this->assertDatabaseMissing('contact_submissions', ['id' => $submission->id]);
});

test('contact submission status progresses correctly', function () {
    $pipeline = [
        LeadStatus::NEW,
        LeadStatus::CONTACTED,
        LeadStatus::QUALIFIED,
        LeadStatus::PROPOSAL,
        LeadStatus::WON,
    ];

    $submission = ContactSubmission::factory()->create();

    foreach ($pipeline as $index => $status) {
        $this->actingAs($this->admin)
            ->put(route('admin.contact-submissions.update', $submission), [
                'status' => $status->value,
            ])->assertSessionHas('success');

        $submission->refresh();
        expect($submission->status)->toBe($status);
    }
});

test('contact submission assigned_to must exist if provided', function () {
    $submission = ContactSubmission::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('admin.contact-submissions.update', $submission), [
            'status' => LeadStatus::WON->value,
            'assigned_to' => 99999,
        ])
        ->assertSessionHasErrors('assigned_to');
});

test('contact submission responded_at cannot be in future', function () {
    $submission = ContactSubmission::factory()->create();
    $futureDate = now()->addDay()->format('Y-m-d\TH:i');

    $this->actingAs($this->admin)
        ->put(route('admin.contact-submissions.update', $submission), [
            'status' => LeadStatus::WON->value,
            'responded_at' => $futureDate,
        ])
        ->assertSessionHasErrors('responded_at');
});

test('contact submission can be filtered by status', function () {
    ContactSubmission::factory()->create(['status' => LeadStatus::NEW->value]);
    ContactSubmission::factory()->create(['status' => LeadStatus::WON->value]);
    ContactSubmission::factory()->create(['status' => LeadStatus::LOST->value]);

    $this->actingAs($this->admin)
        ->get(route('admin.contact-submissions.index'))
        ->assertOk()
        ->assertSee(LeadStatus::NEW->label())
        ->assertSee(LeadStatus::WON->label())
        ->assertSee(LeadStatus::LOST->label());
});

test('contact submission responds to activity log', function () {
    $submission = ContactSubmission::factory()->create();

    // Model creation should log an activity via LogsActivity trait
    expect($submission->activitiesAsSubject()->exists())->toBeTrue();

    $activity = $submission->activitiesAsSubject()->first();
    expect($activity->log_name)->toBe('contact_submission');
});
