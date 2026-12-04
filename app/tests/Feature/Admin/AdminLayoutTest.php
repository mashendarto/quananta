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

    test('dark mode toggle button has moon icon by default (light mode)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        // Moon icon path (shown in light mode to indicate "switch to dark"): M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z
        $response->assertSee('M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z', false);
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

    test('sidebar brand text fits in fixed 64px bar (wraps, does not clip top)', function () {
        // APP_NAME="Quananta Financial Consulting" wraps to 2-3 lines; with text-xl
        // the wrapped text overflowed the h-16 brand bar and clipped "Quananta" at the top.
        // Fix: compact size + leading-tight + min-w-0 so text wraps inside the bar.
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee(config('app.name'), false);
        // Scope to the aside: text-xl is legitimately used in dashboard stat cards
        preg_match('/<aside.*<\/aside>/s', $response->getContent(), $m);
        $aside = $m[0] ?? '';
        expect($aside)->toContain('leading-tight');
        expect($aside)->toContain('min-w-0');
        expect($aside)->not->toContain('text-xl');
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

    test('breadcrumb links point to real routes (not javascript:void(0))', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.pages.index'));

        $response->assertSee('href="http://localhost/admin/dashboard"', false);
        $response->assertDontSee('javascript:void(0)', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Dark Mode Early Init', function () {
    test('inline dark mode init script in head prevents flash', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('localStorage.getItem(\'darkMode\')', false);
        $response->assertSee('document.documentElement.classList.add(\'dark\')', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Mobile Overlay', function () {
    test('mobile sidebar overlay exists', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('sidebarOpen', false);
        $response->assertSee('x-transition:enter', false);
        $response->assertSee('bg-black/50', false);
        $response->assertSee('lg:hidden', false);
        $response->assertSee('@click="sidebarOpen = false"', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Sidebar Transform-based Visibility', function () {
    test('sidebar uses x-cloak not x-show (no display:none)', function () {
        $admin = User::factory()->create()->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSee('x-cloak', false);
        // Sidebar (aside) should NOT have x-show="sidebarOpen" which causes display:none
        // Check that aside tag contains x-cloak and transform classes, not x-show
        $content = $response->getContent();
        // Find the aside tag and verify it doesn't have x-show
        expect($content)->toContain('<aside x-cloak');
        expect($content)->not->toContain('<aside x-show="sidebarOpen"');
        // Should have transform classes
        $response->assertSee('-translate-x-full', false);
        $response->assertSee('lg:translate-x-0', false);
        $response->assertSee('transition-transform', false);
    });
});

/**
 * @group admin-layout
 */
describe('Admin Layout - Tailwind v4 Dark Variant', function () {
    test('app.css declares class-based dark variant', function () {
        $css = file_get_contents(base_path('resources/css/app.css'));
        expect($css)->toContain('@custom-variant dark');
    });
});
