<?php

use App\Enums\Status;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('team member factory creates a draft member by default', function () {
    $member = TeamMember::factory()->create();

    expect($member->status)->toBe(Status::DRAFT);
});

test('team member factory defaults sort order to zero', function () {
    $member = TeamMember::factory()->create();

    expect($member->sort_order)->toBe(0);
});

test('team member persists profile fields', function () {
    $member = TeamMember::factory()->create([
        'name' => 'Budi Santoso',
        'role' => 'Managing Partner',
        'bio' => 'Pengalaman 15 tahun di industri keuangan.',
        'linkedin_url' => 'https://www.linkedin.com/in/budisantoso',
    ]);

    expect($member->name)->toBe('Budi Santoso')
        ->and($member->role)->toBe('Managing Partner')
        ->and($member->bio)->toBe('Pengalaman 15 tahun di industri keuangan.')
        ->and($member->linkedin_url)->toBe('https://www.linkedin.com/in/budisantoso');
});

test('team member linkedin url is nullable', function () {
    $member = TeamMember::factory()->create(['linkedin_url' => null]);

    expect($member->linkedin_url)->toBeNull();
});

test('team member published scope returns only active members', function () {
    $published = TeamMember::factory()->published()->create();
    TeamMember::factory()->draft()->create();
    TeamMember::factory()->archived()->create();

    $members = TeamMember::published()->get();

    expect($members)->toHaveCount(1)
        ->and($members->first()->is($published))->toBeTrue();
});

test('team member draft scope returns only draft members', function () {
    $draft = TeamMember::factory()->draft()->create();
    TeamMember::factory()->published()->create();
    TeamMember::factory()->archived()->create();

    $members = TeamMember::draft()->get();

    expect($members)->toHaveCount(1)
        ->and($members->first()->is($draft))->toBeTrue();
});

test('team member ordered scope sorts by sort order ascending', function () {
    $third = TeamMember::factory()->create(['sort_order' => 3]);
    $first = TeamMember::factory()->create(['sort_order' => 1]);
    $second = TeamMember::factory()->create(['sort_order' => 2]);

    expect(TeamMember::ordered()->pluck('id')->all())->toBe([
        $first->id,
        $second->id,
        $third->id,
    ]);
});

test('team member photo media collection stores images', function () {
    Storage::fake('public');

    $member = TeamMember::factory()->create();
    $member->addMedia(UploadedFile::fake()->image('budi.jpg'))
        ->toMediaCollection('photo');

    expect($member->getFirstMediaUrl('photo'))->not->toBeEmpty();
});
