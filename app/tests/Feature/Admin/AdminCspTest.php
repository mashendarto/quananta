<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

/**
 * The CSP ignores 'unsafe-inline' as soon as a nonce is present, so a native
 * `onsubmit="return confirm(...)"` never runs in production. Every destructive
 * form therefore has to use Alpine, which is evaluated with 'unsafe-eval'.
 */
test('admin views do not rely on inline event handler attributes', function () {
    $paths = array_merge(
        File::allFiles(resource_path('views/admin')),
        File::allFiles(resource_path('views/components/admin')),
    );

    $offenders = [];

    foreach ($paths as $file) {
        $path = $file->getPathname();
        $contents = file_get_contents($path);

        if (preg_match('/\son(?:submit|click|change|input|load|error)\s*=/i', $contents)) {
            $offenders[] = str_replace(resource_path('views').'/', '', $path);
        }
    }

    expect($offenders)->toBe([]);
});

test('the admin layout scripts carry the CSP nonce', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

    $response->assertOk();

    $html = $response->getContent();
    $nonce = $response->viewData('cspNonce');

    expect($nonce)->not->toBeEmpty()
        ->and($html)->toContain('<script nonce="'.$nonce.'">');

    // Every <script> tag without a src must carry the request nonce.
    preg_match_all('/<script\b[^>]*>/i', $html, $matches);

    foreach ($matches[0] as $tag) {
        if (str_contains($tag, ' src=')) {
            continue;
        }

        expect($tag)->toContain('nonce="'.$nonce.'"');
    }
});
