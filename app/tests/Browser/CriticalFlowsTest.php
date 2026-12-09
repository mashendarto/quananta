<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\Service;
use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
});

test('a visitor can go from the homepage to a service and send the contact form', function () {
    Service::factory()->published()->create(['title' => 'Risk Advisory']);

    $page = visit('/');

    $page->assertSee('Quananta')
        ->assertNoJavaScriptErrors()
        ->click('button[aria-controls="menu-layanan"]')
        ->click('#menu-layanan a:has-text("Semua Layanan")')
        ->assertPathIs('/services')
        ->assertSee('Risk Advisory')
        ->click('a:has-text("Pelajari lebih lanjut")')
        ->assertPathBeginsWith('/service/')
        ->assertSee('Risk Advisory')
        ->click('Konsultasi Gratis')
        ->assertPathIs('/contact')
        ->assertSee('Kontak')
        ->type('name', 'Rina Pengunjung')
        ->type('email', 'rina@example.test')
        ->type('phone', '08123456789')
        ->type('company', 'PT Contoh')
        ->type('message', 'Saya ingin berkonsultasi tentang pembiayaan proyek ekspansi pabrik.')
        ->click('Kirim Pesan')
        ->assertSee('Terima kasih! Pesan Anda telah dikirim.');

    $this->assertDatabaseHas('contact_submissions', [
        'email' => 'rina@example.test',
        'name' => 'Rina Pengunjung',
    ]);
});

test('an admin can log in, create a page, publish it, and see it on the public site', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.test',
        'password' => bcrypt('password'),
    ])->assignRole('admin');

    $page = visit('/admin/login');

    $page->assertNoJavaScriptErrors()
        ->type('email', 'admin@example.test')
        ->type('password', 'password')
        ->click('button[type="submit"]')
        ->assertPathIs('/admin/dashboard')
        ->assertSee('Dashboard')
        ->navigate('/admin/pages/create')
        ->assertSee('Tambah Halaman')
        ->type('title', 'Halaman Browser')
        ->type('slug', 'halaman-browser')
        ->select('status', Status::ACTIVE->value)
        ->click('Simpan')
        ->assertPathIs('/admin/pages')
        ->assertSee('Halaman Browser')
        ->navigate('/halaman-browser')
        ->assertSee('Halaman Browser');

    $this->assertAuthenticatedAs($admin);
});

test('a reader can open a blog post from the listing and use the share links', function () {
    BlogPost::factory()->published()->create([
        'title' => 'Judul Browser Uji',
        'excerpt' => 'Ringkasan untuk pengujian browser.',
    ]);

    $page = visit('/blog');

    $page->assertNoJavaScriptErrors()
        ->assertSee('Judul Browser Uji')
        ->click('Judul Browser Uji')
        ->assertPathBeginsWith('/blog/')
        ->assertSee('Judul Browser Uji')
        ->assertPresent('a[href*="linkedin.com/sharing/share-offsite"]')
        ->assertPresent('a[href*="x.com/intent/post"]')
        ->assertAttributeContains('a[href*="linkedin.com/sharing/share-offsite"]', 'href', 'url=')
        ->assertAttributeContains('a[href*="x.com/intent/post"]', 'href', 'text=');
});
