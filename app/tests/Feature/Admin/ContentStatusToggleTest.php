<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

/**
 * The dashboard is the switch for what the public site shows. Each test drives
 * the real admin endpoint (the same PUT the form submits) and then reads the
 * public pages, so a regression in either half fails here.
 */
beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('deactivating a page hides it from the public site and activating restores it', function () {
    $page = Page::factory()->published()->create([
        'title' => ['id' => 'Halaman Uji Status', 'en' => 'Status Test Page'],
        'slug' => 'halaman-uji-status',
    ]);

    $this->get('/halaman-uji-status')->assertOk()->assertSee('Halaman Uji Status');
    $this->get('/sitemap.xml')->assertSee('halaman-uji-status');

    $this->actingAs($this->admin)
        ->put(route('admin.pages.update', $page), [
            'title' => ['id' => 'Halaman Uji Status', 'en' => 'Status Test Page'],
            'slug' => 'halaman-uji-status',
            'status' => Status::INACTIVE->value,
        ])
        ->assertRedirect(route('admin.pages.index'));

    $this->get('/halaman-uji-status')->assertNotFound();
    $this->get('/sitemap.xml')->assertDontSee('halaman-uji-status');

    $this->actingAs($this->admin)
        ->put(route('admin.pages.update', $page), [
            'title' => ['id' => 'Halaman Uji Status', 'en' => 'Status Test Page'],
            'slug' => 'halaman-uji-status',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.pages.index'));

    $this->get('/halaman-uji-status')->assertOk()->assertSee('Halaman Uji Status');
});

test('deactivating a service hides it from the listing, home, and detail page', function () {
    $service = Service::factory()->published()->create([
        'title' => 'Layanan Uji Status',
        'slug' => 'layanan-uji-status',
    ]);

    $this->get(route('services'))->assertOk()->assertSee('Layanan Uji Status');

    $this->actingAs($this->admin)
        ->put(route('admin.services.update', $service), [
            'title' => 'Layanan Uji Status',
            'slug' => 'layanan-uji-status',
            'status' => Status::INACTIVE->value,
        ])
        ->assertRedirect(route('admin.services.index'));

    $this->get(route('services'))->assertOk()->assertDontSee('Layanan Uji Status');
    $this->get(route('services.show', $service))->assertNotFound();

    $this->actingAs($this->admin)
        ->put(route('admin.services.update', $service), [
            'title' => 'Layanan Uji Status',
            'slug' => 'layanan-uji-status',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.services.index'));

    $this->get(route('services'))->assertOk()->assertSee('Layanan Uji Status');
});

test('deactivating a case study hides it from every public surface', function () {
    $caseStudy = CaseStudy::factory()->published()->create([
        'title' => 'Studi Uji Status',
        'slug' => 'studi-uji-status',
        'description' => 'Ringkasan studi uji status.',
    ]);

    $this->get(route('case-studies'))->assertOk()->assertSee('Studi Uji Status');
    $this->get(route('home'))->assertOk()->assertSee('Studi Uji Status');

    $this->actingAs($this->admin)
        ->put(route('admin.case-studies.update', $caseStudy), [
            'title' => 'Studi Uji Status',
            'slug' => 'studi-uji-status',
            'description' => 'Ringkasan studi uji status.',
            'status' => Status::INACTIVE->value,
        ])
        ->assertRedirect(route('admin.case-studies.index'));

    $this->get(route('case-studies'))->assertOk()->assertDontSee('Studi Uji Status');
    $this->get(route('home'))->assertOk()->assertDontSee('Studi Uji Status');
    $this->get(route('case-studies.show', $caseStudy))->assertNotFound();
    $this->get('/sitemap.xml')->assertDontSee('studi-uji-status');

    $this->actingAs($this->admin)
        ->put(route('admin.case-studies.update', $caseStudy), [
            'title' => 'Studi Uji Status',
            'slug' => 'studi-uji-status',
            'description' => 'Ringkasan studi uji status.',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.case-studies.index'));

    $this->get(route('case-studies'))->assertOk()->assertSee('Studi Uji Status');
});

test('deactivating a team member removes them from the team and about pages', function () {
    $member = TeamMember::factory()->published()->create([
        'name' => 'Anggota Uji Status',
        'slug' => 'anggota-uji-status',
        'role' => 'Penguji',
    ]);

    $this->get(route('team'))->assertOk()->assertSee('Anggota Uji Status');
    $this->get(route('about'))->assertOk()->assertSee('Anggota Uji Status');

    $this->actingAs($this->admin)
        ->put(route('admin.team-members.update', $member), [
            'name' => 'Anggota Uji Status',
            'slug' => 'anggota-uji-status',
            'role' => 'Penguji',
            'status' => Status::INACTIVE->value,
        ])
        ->assertRedirect(route('admin.team-members.index'));

    $this->get(route('team'))->assertOk()->assertDontSee('Anggota Uji Status');
    $this->get(route('about'))->assertOk()->assertDontSee('Anggota Uji Status');

    $this->actingAs($this->admin)
        ->put(route('admin.team-members.update', $member), [
            'name' => 'Anggota Uji Status',
            'slug' => 'anggota-uji-status',
            'role' => 'Penguji',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.team-members.index'));

    $this->get(route('team'))->assertOk()->assertSee('Anggota Uji Status');
});

test('deactivating a blog post hides it from the listing, home, rss, and detail page', function () {
    $post = BlogPost::factory()->published()->create([
        'title' => 'Artikel Uji Status',
        'slug' => 'artikel-uji-status',
    ]);

    $this->get(route('blog'))->assertOk()->assertSee('Artikel Uji Status');

    $this->actingAs($this->admin)
        ->put(route('admin.blog-posts.update', $post), [
            'title' => 'Artikel Uji Status',
            'slug' => 'artikel-uji-status',
            'status' => Status::INACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->get(route('blog'))->assertOk()->assertDontSee('Artikel Uji Status');
    $this->get(route('home'))->assertOk()->assertDontSee('Artikel Uji Status');
    $this->get(route('blog.rss'))->assertDontSee('Artikel Uji Status');
    $this->get(route('blog.show', $post))->assertNotFound();

    $this->actingAs($this->admin)
        ->put(route('admin.blog-posts.update', $post), [
            'title' => 'Artikel Uji Status',
            'slug' => 'artikel-uji-status',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->get(route('blog'))->assertOk()->assertSee('Artikel Uji Status');
});

test('every content form offers a status control with the deactivate options', function () {
    $editors = [
        route('admin.pages.edit', Page::factory()->create()),
        route('admin.services.edit', Service::factory()->create()),
        route('admin.case-studies.edit', CaseStudy::factory()->create()),
        route('admin.team-members.edit', TeamMember::factory()->create()),
        route('admin.blog-posts.edit', BlogPost::factory()->create()),
    ];

    foreach ($editors as $url) {
        $this->actingAs($this->admin)
            ->get($url)
            ->assertOk()
            ->assertSee('name="status"', false)
            ->assertSee('Tidak Aktif')
            ->assertSee('Diarsipkan');
    }
});
