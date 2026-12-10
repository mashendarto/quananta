<?php

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');

    $this->admin = User::factory()->create()->assignRole('admin');
});

describe('Block editor persistence via PageController', function () {
    test('store accepts content_blocks as JSON string and persists normalized blocks', function () {
        $payload = json_encode([
            ['id' => 'block-1', 'type' => 'text', 'data' => ['text' => 'Konten halaman']],
            ['id' => 'block-2', 'type' => 'hero', 'data' => ['heading' => 'Selamat datang']],
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Tentang Kami'],
            'slug' => 'tentang-kami',
            'content_blocks' => ['id' => $payload],
        ]);

        $response->assertRedirect(route('admin.pages.index'));

        $page = Page::where('slug', 'tentang-kami')->first();

        expect($page)->not->toBeNull()
            ->and($page->contentBlocks())->toHaveCount(2)
            ->and($page->contentBlocks()[0]['type'])->toBe('text')
            ->and($page->contentBlocks()[0]['data']['text'])->toBe('Konten halaman')
            ->and($page->contentBlocks()[1]['data']['heading'])->toBe('Selamat datang');
    });

    test('store generates ids server-side when client omits them', function () {
        $payload = json_encode([
            ['type' => 'text', 'data' => ['text' => 'Tanpa id']],
        ]);

        $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Tanpa ID'],
            'slug' => 'halaman-tanpa-id',
            'content_blocks' => ['id' => $payload],
        ]);

        $page = Page::where('slug', 'halaman-tanpa-id')->first();
        $blocks = $page->contentBlocks();

        expect($blocks)->toHaveCount(1)
            ->and($blocks[0]['id'])->toBeString()->not->toBeEmpty();
    });

    test('store rejects malformed content_blocks JSON with a validation error', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Rusak'],
            'slug' => 'halaman-rusak',
            'content_blocks' => ['id' => '{not-valid-json'],
        ]);

        $response->assertSessionHasErrors('content_blocks.id');
        expect(Page::where('slug', 'halaman-rusak')->exists())->toBeFalse();
    });

    test('store rejects content_blocks that is not a JSON array', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Salah Tipe'],
            'slug' => 'halaman-salah-tipe',
            'content_blocks' => ['id' => json_encode('hanya string')],
        ]);

        $response->assertSessionHasErrors('content_blocks.id');
    });

    test('store rejects blocks with unknown type', function () {
        $payload = json_encode([
            ['type' => 'hologram', 'data' => []],
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Tipe Aneh'],
            'slug' => 'tipe-aneh',
            'content_blocks' => ['id' => $payload],
        ]);

        $response->assertSessionHasErrors('content_blocks.id');
        expect(Page::where('slug', 'tipe-aneh')->exists())->toBeFalse();
    });

    test('store rejects block data that is not an object', function () {
        $payload = json_encode([
            ['type' => 'text', 'data' => 'bukan-object'],
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Data Aneh'],
            'slug' => 'data-aneh',
            'content_blocks' => ['id' => $payload],
        ]);

        $response->assertSessionHasErrors('content_blocks.id');
    });

    test('store rejects block data violating per-type registry rules', function () {
        $payload = json_encode([
            ['type' => 'hero', 'data' => ['heading' => str_repeat('x', 256)]],
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Heading Kepanjangan'],
            'slug' => 'heading-kepanjangan',
            'content_blocks' => ['id' => $payload],
        ]);

        $response->assertSessionHasErrors('content_blocks.id');
        expect(Page::where('slug', 'heading-kepanjangan')->exists())->toBeFalse();

        $message = session('errors')->get('content_blocks.id')[0] ?? '';
        expect($message)->toContain('Blok #1')->toContain('Hero');
    });

    test('store strips keys outside the block field definitions', function () {
        $payload = json_encode([
            ['type' => 'text', 'data' => ['text' => 'Aman', 'rogue' => 'dibuang']],
        ]);

        $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Bersih'],
            'slug' => 'halaman-bersih',
            'content_blocks' => ['id' => $payload],
        ]);

        $page = Page::where('slug', 'halaman-bersih')->first();

        expect($page->contentBlocks()[0]['data'])->toBe(['text' => 'Aman']);
    });

    test('store allows pages without content_blocks (nullable)', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Polos'],
            'slug' => 'halaman-polos',
        ]);

        $response->assertRedirect(route('admin.pages.index'));

        $page = Page::where('slug', 'halaman-polos')->first();

        expect($page->contentBlocks())->toBeEmpty();
    });

    test('update replaces content_blocks with new JSON', function () {
        $page = Page::factory()->create([
            'title' => ['id' => 'Halaman Lama'],
            'slug' => 'halaman-lama',
            'content_blocks' => [['type' => 'text', 'data' => ['text' => 'Lama']]],
        ]);

        $newBlocks = json_encode([
            ['type' => 'hero', 'data' => ['heading' => 'Baru']],
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.pages.update', $page), [
            'title' => ['id' => 'Halaman Lama'],
            'slug' => 'halaman-lama',
            'content_blocks' => ['id' => $newBlocks],
        ]);

        $response->assertRedirect(route('admin.pages.index'));

        $page->refresh();
        $blocks = $page->contentBlocks();

        expect($blocks)->toHaveCount(1)
            ->and($blocks[0]['type'])->toBe('hero')
            ->and($blocks[0]['data']['heading'])->toBe('Baru');
    });
});
