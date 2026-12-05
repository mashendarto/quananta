<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');

    $this->admin = User::factory()->create()->assignRole('admin');
});

describe('Block preview endpoint', function () {
    test('guest cannot access the preview endpoint', function () {
        $response = $this->post(route('admin.pages.preview'), [
            'content_blocks' => json_encode([]),
        ]);

        $response->assertRedirect(route('admin.login'));
    });

    test('user without admin or editor role is forbidden', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.pages.preview'), [
            'content_blocks' => json_encode([]),
        ]);

        $response->assertForbidden();
    });

    test('returns rendered html for valid blocks', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.preview'), [
            'content_blocks' => json_encode([
                ['id' => 'blk-1', 'type' => 'hero', 'data' => [
                    'heading' => 'Konsultan Keuangan Terpercaya',
                    'subheading' => 'Membantu bisnis Anda tumbuh',
                ]],
                ['id' => 'blk-2', 'type' => 'divider', 'data' => []],
            ]),
        ]);

        $response->assertOk()
            ->assertJsonStructure(['html']);

        $html = $response->json('html');

        expect($html)->toContain('Konsultan Keuangan Terpercaya')
            ->and($html)->toContain('Membantu bisnis Anda tumbuh')
            ->and($html)->toContain('<hr');
    });

    test('returns rendered html for blocks with populated data', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.preview'), [
            'content_blocks' => json_encode([
                ['id' => 'blk-1', 'type' => 'stats', 'data' => ['title' => 'Statistik Kami']],
            ]),
        ]);

        $response->assertOk();

        expect($response->json('html'))->toContain('Statistik Kami');
    });

    test('empty content returns empty html with 200', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.preview'), [
            'content_blocks' => '',
        ]);

        $response->assertOk()
            ->assertJson(['html' => '']);
    });

    test('invalid json returns validation error', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.preview'), [
            'content_blocks' => '{not-valid-json',
        ]);

        $response->assertSessionHasErrors('content_blocks');
    });

    test('unknown block type returns validation error', function () {
        $response = $this->actingAs($this->admin)->post(route('admin.pages.preview'), [
            'content_blocks' => json_encode([
                ['id' => 'blk-1', 'type' => 'unknown-block', 'data' => []],
            ]),
        ]);

        $response->assertSessionHasErrors('content_blocks');
    });

    test('editor role can access the preview endpoint', function () {
        $editor = User::factory()->create()->assignRole('editor');

        $response = $this->actingAs($editor)->post(route('admin.pages.preview'), [
            'content_blocks' => json_encode([
                ['type' => 'text', 'data' => ['text' => 'Blok teks editor']],
            ]),
        ]);

        $response->assertOk()
            ->assertJsonStructure(['html']);

        expect($response->json('html'))->toContain('Blok teks editor');
    });
});
