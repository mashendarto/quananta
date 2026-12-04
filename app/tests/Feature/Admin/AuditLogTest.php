<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');
});

test('audit log records model creation', function () {
    $admin = User::factory()->create()->assignRole('admin');

    $response = $this->actingAs($admin)->post(route('admin.services.store'), [
        'title' => 'Financial Planning',
        'description' => 'Test description',
        'status' => 'active',
    ]);

    // Should have 1 activity (created) - factory doesn't create in this test
    expect(Activity::count())->toBe(1);

    $activity = Activity::first();
    expect($activity->causer_id)->toBe($admin->id);
    expect($activity->event)->toBe('created');
    expect($activity->subject_type)->toBe(Service::class);
    // For 'created', attribute_changes only has 'attributes' key with all values
    // attribute_changes is a Collection, 'attributes' key contains an array
    expect($activity->attribute_changes->get('attributes')['title'])->toBe('Financial Planning');
});

test('audit log records model update', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $service = Service::factory()->create(['title' => 'Original Title']);

    // Factory create logs 1 'created' activity
    expect(Activity::count())->toBe(1);

    $this->actingAs($admin)->put(route('admin.services.update', $service), [
        'title' => 'Updated Title',
        'description' => 'Test description',
        'status' => 'active',
    ]);

    // Now should have 2 activities (created + updated)
    expect(Activity::count())->toBe(2);

    $activity = Activity::where('event', 'updated')->first();
    expect($activity->event)->toBe('updated');
    // For 'updated', attribute_changes has 'attributes' (new) and 'old' (previous)
    expect($activity->attribute_changes->get('attributes')['title'])->toBe('Updated Title');
    expect($activity->attribute_changes->get('old')['title'])->toBe('Original Title');
});

test('audit log records model deletion', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $service = Service::factory()->create();

    // Factory create logs 1 'created' activity
    expect(Activity::count())->toBe(1);

    $this->actingAs($admin)->delete(route('admin.services.destroy', $service));

    // Now should have 2 activities (created + deleted)
    expect(Activity::count())->toBe(2);

    $activity = Activity::where('event', 'deleted')->first();
    expect($activity->event)->toBe('deleted');
    expect($activity->subject_id)->toBe($service->id);
    // For 'deleted', attribute_changes only has 'old' key
    expect($activity->attribute_changes->get('old')['title'])->toBe($service->title);
});

test('audit log records status change', function () {
    $admin = User::factory()->create()->assignRole('admin');
    $service = Service::factory()->create(['status' => 'draft']);

    // Factory create logs 1 'created' activity
    expect(Activity::count())->toBe(1);

    $this->actingAs($admin)->put(route('admin.services.update', $service), [
        'title' => $service->title,
        'description' => $service->description,
        'status' => 'active',
    ]);

    // Now should have 2 activities (created + updated)
    expect(Activity::count())->toBe(2);

    $activity = Activity::where('event', 'updated')->first();
    // For 'updated', attribute_changes has 'attributes' (new) and 'old' (previous)
    expect($activity->attribute_changes->get('old')['status'])->toBe('draft');
    expect($activity->attribute_changes->get('attributes')['status'])->toBe('active');
});

test('audit log does not record for guest user', function () {
    // Create a service - this will log 'created' activity
    $service = Service::factory()->create();
    $initialCount = Activity::count();
    expect($initialCount)->toBe(1);

    // Guest deletion should NOT log 'deleted' activity (controller middleware blocks it)
    $this->delete(route('admin.services.destroy', $service));

    // Only the initial 'created' activity should exist
    expect(Activity::where('event', 'deleted')->count())->toBe(0);
    expect(Activity::count())->toBe(1); // Total count unchanged
});
