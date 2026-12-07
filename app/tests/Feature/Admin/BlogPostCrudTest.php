<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('admin can view blog posts index', function () {
    BlogPost::factory()->count(3)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.blog-posts.index'))
        ->assertOk()
        ->assertSee('Daftar Postingan');
});

test('admin can view blog post create page', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.blog-posts.create'))
        ->assertOk()
        ->assertSee('Tambah Postingan Blog');
});

test('admin can save a new blog post', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Artikel Baru',
            'slug' => 'artikel-baru',
            'excerpt' => 'Ringkasan artikel',
            'content' => [['id' => '1', 'type' => 'text', 'data' => ['content' => '<p>Isi artikel</p>']]],
            'tags' => ['tag1', 'tag2'],
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->assertDatabaseHas('blog_posts', ['slug' => 'artikel-baru']);
    $post = BlogPost::where('slug', 'artikel-baru')->first();
    $this->assertEquals($this->admin->id, $post->author_id);
});

test('admin can view blog post show page', function () {
    $blogPost = BlogPost::factory()->create(['author_id' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->get(route('admin.blog-posts.show', $blogPost))
        ->assertOk()
        ->assertSee($blogPost->title);
});

test('admin can edit blog post', function () {
    $blogPost = BlogPost::factory()->create(['title' => 'Judul Lama', 'author_id' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->put(route('admin.blog-posts.update', $blogPost), [
            'title' => 'Judul Baru',
            'slug' => 'judul-baru',
            'excerpt' => 'Ringkasan baru',
            'content' => [],
            'tags' => ['baru'],
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->assertDatabaseHas('blog_posts', [
        'id' => $blogPost->id,
        'title' => json_encode(['id' => 'Judul Baru']),
        'slug' => 'judul-baru',
    ]);
});

test('admin can delete blog post', function () {
    $blogPost = BlogPost::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.blog-posts.destroy', $blogPost))
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->assertDatabaseMissing('blog_posts', ['id' => $blogPost->id]);
});

test('admin can delete a blog post that has a featured image', function () {
    Storage::fake('public');

    $blogPost = BlogPost::factory()->create();
    $blogPost->addMedia(UploadedFile::fake()->image('cover.jpg'))
        ->toMediaCollection('featured_image');

    $mediaId = $blogPost->getFirstMedia('featured_image')->id;

    $this->actingAs($this->admin)
        ->delete(route('admin.blog-posts.destroy', $blogPost))
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->assertDatabaseMissing('blog_posts', ['id' => $blogPost->id]);
    $this->assertDatabaseMissing('media', ['id' => $mediaId]);
});

test('blog post validation requires title', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'slug' => 'tanpa-judul',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('title');
});

test('blog post validation requires slug', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Ada Judul',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('slug');
});

test('blog post slug must be unique', function () {
    BlogPost::factory()->create(['slug' => 'unikal']);

    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Duplikat',
            'slug' => 'unikal',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('slug');
});

test('blog post content must be an array', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Test',
            'slug' => 'test-content',
            'content' => 'not an array',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('content');
});

test('blog post tags must be an array', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Test',
            'slug' => 'test-tags',
            'tags' => 'not an array',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('tags');
});

test('blog post published_at cannot be in future', function () {
    $futureDate = now()->addDay()->format('Y-m-d\TH:i');

    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Test',
            'slug' => 'test-future',
            'published_at' => $futureDate,
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('published_at');
});
