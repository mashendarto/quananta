<?php

use App\Models\MediaAsset;
use App\Models\Page;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');

    Storage::fake('public');

    $this->admin = User::factory()->create()->assignRole('admin');
});

function libraryUpload(array $overrides = []): array
{
    return array_merge([
        'file' => UploadedFile::fake()->image('kantor.png', 800, 600),
        'name' => 'Kantor Jakarta',
        'alt' => 'Ruang rapat dengan jendela besar',
    ], $overrides);
}

test('an admin can upload an image into the reusable library', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.media-library.store'), libraryUpload())
        ->assertRedirect()
        ->assertSessionHas('status');

    $asset = MediaAsset::query()->firstOrFail();

    expect($asset->display_name)->toBe('Kantor Jakarta')
        ->and($asset->alt)->toBe('Ruang rapat dengan jendela besar')
        ->and($asset->getFirstMedia('library'))->not->toBeNull()
        ->and($asset->url)->toContain('/storage/');
});

test('the picker feed returns the fields the dialog needs', function () {
    $asset = MediaAsset::create(['name' => 'Logo', 'alt' => 'Logo Quananta']);
    $asset->addMedia(UploadedFile::fake()->image('logo.png', 640, 480))->toMediaCollection('library');

    $response = $this->actingAs($this->admin)
        ->getJson(route('admin.media-library.picker'))
        ->assertOk()
        ->assertJsonPath('items.0.id', $asset->id)
        ->assertJsonPath('items.0.name', 'Logo')
        ->assertJsonPath('items.0.alt', 'Logo Quananta');

    expect($response->json('items.0.url'))->toBeString()->not->toBe('')
        ->and($response->json('items.0.thumb'))->toBeString()->not->toBe('');
});

test('picker search filters the library', function () {
    $named = MediaAsset::create(['name' => 'Gedung Surabaya', 'alt' => 'Fasad kaca']);
    $named->addMedia(UploadedFile::fake()->image('a.png', 800, 600))->toMediaCollection('library');

    $other = MediaAsset::create(['name' => 'Tim', 'alt' => 'Foto potret karyawan']);
    $other->addMedia(UploadedFile::fake()->image('b.png', 800, 600))->toMediaCollection('library');

    $this->actingAs($this->admin)
        ->getJson(route('admin.media-library.picker', ['q' => 'surabaya']))
        ->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertJsonPath('items.0.id', $named->id);

    $this->actingAs($this->admin)
        ->getJson(route('admin.media-library.picker', ['q' => 'potret']))
        ->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertJsonPath('items.0.id', $other->id);
});

test('a picker upload answers with the created asset as JSON', function () {
    $this->actingAs($this->admin)
        ->postJson(route('admin.media-library.store'), libraryUpload(['name' => 'Dari dialog']))
        ->assertOk()
        ->assertJsonPath('item.name', 'Dari dialog');

    expect(MediaAsset::query()->count())->toBe(1);
});

test('an editor can rename a library image without re-uploading it', function () {
    $asset = MediaAsset::create(['name' => 'Lama']);
    $asset->addMedia(UploadedFile::fake()->image('a.png', 800, 600))->toMediaCollection('library');

    $mediaId = $asset->getFirstMedia('library')->id;

    $this->actingAs($this->admin)
        ->patch(route('admin.media-library.update', $asset), [
            'name' => 'Baru',
            'alt' => 'Teks alternatif baru',
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($asset->fresh()->name)->toBe('Baru')
        ->and($asset->fresh()->alt)->toBe('Teks alternatif baru')
        ->and($asset->fresh()->getFirstMedia('library')->id)->toBe($mediaId);
});

test('deleting a library image removes the row and the file record', function () {
    $asset = MediaAsset::create(['name' => 'Hapus']);
    $asset->addMedia(UploadedFile::fake()->image('a.png', 800, 600))->toMediaCollection('library');

    $mediaId = $asset->getFirstMedia('library')->id;

    $this->actingAs($this->admin)
        ->delete(route('admin.media-library.destroy', $asset))
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(MediaAsset::query()->count())->toBe(0);
    $this->assertDatabaseMissing('media', ['id' => $mediaId]);
});

test('library uploads reject unsafe or oversized files', function (string $filename, string $mime, int $kb) {
    $this->actingAs($this->admin)
        ->postJson(route('admin.media-library.store'), [
            'file' => UploadedFile::fake()->create($filename, $kb, $mime),
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('file');

    expect(MediaAsset::query()->count())->toBe(0);
})->with([
    'svg carrying script' => ['evil.svg', 'image/svg+xml', 10],
    'php renamed as png' => ['evil.php', 'image/png', 10],
    'over five megabytes' => ['besar.png', 'image/png', 6000],
]);

test('attaching a library image copies it onto a content record', function () {
    $asset = MediaAsset::create(['name' => 'Foto tim']);
    $asset->addMedia(UploadedFile::fake()->image('foto.png', 800, 600))->toMediaCollection('library');

    $member = TeamMember::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.media-library.attach'), [
            'media_asset_id' => $asset->id,
            'target' => 'team-member',
            'target_id' => $member->id,
            'collection' => 'photo',
        ])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect($member->fresh()->getFirstMedia('photo'))->not->toBeNull()
        ->and($member->fresh()->getFirstMedia('photo')->file_name)->toBe('foto.png');

    // Copying, not referencing: deleting the library entry must not remove
    // the image already attached to the team member.
    $asset->delete();

    expect($member->fresh()->getFirstMedia('photo'))->not->toBeNull();
});

test('attaching rejects collections outside the allowlist', function () {
    $asset = MediaAsset::create(['name' => 'Foto']);
    $asset->addMedia(UploadedFile::fake()->image('foto.png', 800, 600))->toMediaCollection('library');

    $member = TeamMember::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.media-library.attach'), [
            'media_asset_id' => $asset->id,
            'target' => 'team-member',
            'target_id' => $member->id,
            'collection' => 'featured_image',
        ])
        ->assertSessionHasErrors('collection');

    expect($member->fresh()->getFirstMedia('featured_image'))->toBeNull();
});

test('the library reports how many pages reference an image', function () {
    $asset = MediaAsset::create(['name' => 'Dipakai']);
    $asset->addMedia(UploadedFile::fake()->image('dipakai.png', 800, 600))->toMediaCollection('library');

    expect($asset->usageCount())->toBe(0);

    Page::factory()->create(['og_image' => $asset->url]);

    expect($asset->usageCount())->toBe(1);
});

test('a user without an admin or editor role cannot reach the library', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.media-library.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->getJson(route('admin.media-library.picker'))
        ->assertForbidden();
});
