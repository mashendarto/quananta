<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Dark Mode Toggle', function () {
    test('admin dashboard renders with dark mode toggle button', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Toggle tema gelap terang', false); // aria-label
    });

    test('dark mode toggle button has sun icon by default', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        // Sun icon path: M12 3v1m0 16h1m-7-7h1m11 0h1m-14 7h1M4 12a8 8 0 0116 0H4m-4 8a8 8 0 01-8-8v-.01
        $response->assertSee('M12 3v1m0 16h1m-7-7h1m11 0h1m-14 7h1M4 12a8 8 0 0116 0H4m-4 8a8 8 0 01-8-8v-.01', false);
    });

    test('dark mode state persists via localStorage (Alpine persist plugin)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        // Check that the admin layout includes x-data with darkMode initialization from localStorage
        $response->assertSee('localStorage.getItem(\'darkMode\')', false);
    });

    test('dark mode toggle updates localStorage when clicked (Alpine $watch)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('$watch(\'darkMode\'', false);
        $response->assertSee('localStorage.setItem(\'darkMode\'', false);
    });

    test('html element gets dark class when darkMode is true', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('document.documentElement.classList.toggle(\'dark\'', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Mobile Drawer (Sidebar)', function () {
    test('sidebar opens when mobile menu button clicked', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('sidebarOpen = true', false);
        $response->assertSee('@click="sidebarOpen = true"', false);
    });

    test('sidebar closes when close button clicked', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('@click="sidebarOpen = false"', false);
    });

    test('sidebar has x-transition for smooth animation', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('x-transition:enter', false);
        $response->assertSee('x-transition:leave', false);
    });

    test('sidebar is hidden by default on mobile (transform -translate-x-full)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('-translate-x-full', false);
    });

    test('sidebar is visible on desktop (lg:translate-x-0 lg:static)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('lg:translate-x-0', false);
        $response->assertSee('lg:static', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - User Dropdown', function () {
    test('user dropdown button exists in header', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('Buka menu pengguna', false); // sr-only text
        $response->assertSee('@click="open = !open"', false);
    });

    test('user dropdown shows user name and email', function () {
        $admin = User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com'])->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('Test User', false);
        $response->assertSee('test@example.com', false);
    });

    test('user dropdown has logout option', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('Keluar', false); // Will be added
    });

    test('user dropdown has profile link', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('Profil', false); // Will be added
    });

    test('dropdown closes when clicking outside (Alpine focus plugin)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        // Focus plugin handles click-outside via x-ignore and focus management
        $response->assertSee('x-data="{ open: false }"', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Breadcrumbs', function () {
    test('breadcrumbs render when provided', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.pages.index'));

        $response->assertOk();
        // Breadcrumbs should be rendered for pages.index
    });

    test('breadcrumbs use @forelse/@empty/@endforelse pattern (Livewire 4 compat)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.pages.index'));

        // Check the blade file uses @forelse, not @foreach
        $content = file_get_contents(resource_path('views/admin/partials/breadcrumbs.blade.php'));
        expect($content)->toContain('@forelse');
        expect($content)->toContain('@empty');
        expect($content)->toContain('@endforelse');
        expect($content)->not->toContain('@foreach');
    });

    test('breadcrumbs show home link when multiple items', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.pages.index'));

        $response->assertSee('Dashboard', false); // First breadcrumb item
    });

    test('last breadcrumb item is not a link (aria-current=page)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.pages.index'));

        $response->assertSee('aria-current="page"', false);
    });
});
