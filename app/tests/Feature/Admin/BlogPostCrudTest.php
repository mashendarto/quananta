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
            'content' => json_encode([
                ['type' => 'text', 'data' => ['text' => 'Isi artikel']],
            ]),
            'tags' => ['tag1', 'tag2'],
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $this->assertDatabaseHas('blog_posts', ['slug' => 'artikel-baru']);
    $post = BlogPost::where('slug', 'artikel-baru')->first();
    $this->assertEquals($this->admin->id, $post->author_id);
    expect($post->content[0]['type'])->toBe('text')
        ->and($post->content[0]['data']['text'])->toBe('Isi artikel');
});

test('the blog form lets an editor pick the byline and write the SEO copy', function () {
    $otherAuthor = User::factory()->create(['name' => 'Penulis Kedua']);

    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Artikel Berbyline',
            'slug' => 'artikel-berbyline',
            'author_id' => $otherAuthor->id,
            'meta_title' => 'Judul SEO Khusus',
            'meta_description' => 'Deskripsi SEO khusus untuk mesin pencari.',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $post = BlogPost::query()->where('slug', 'artikel-berbyline')->firstOrFail();

    expect($post->author_id)->toBe($otherAuthor->id)
        ->and($post->meta_title)->toBe('Judul SEO Khusus')
        ->and($post->meta_description)->toBe('Deskripsi SEO khusus untuk mesin pencari.');
});

test('the blog form renders the author choices', function () {
    $blogPost = BlogPost::factory()->create(['author_id' => $this->admin->id]);
    $otherAuthor = User::factory()->create(['name' => 'Penulis Kedua']);

    $this->actingAs($this->admin)
        ->get(route('admin.blog-posts.edit', $blogPost))
        ->assertOk()
        ->assertSee('Penulis Kedua')
        ->assertSee($this->admin->name);
});

test('the blog form preselects the saved status', function () {
    $blogPost = BlogPost::factory()->create([
        'status' => Status::ACTIVE->value,
        'author_id' => $this->admin->id,
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.blog-posts.edit', $blogPost))
        ->assertOk()
        ->assertSee('value="active" selected', false);
});

test('the blog form saves tags submitted as a JSON string', function () {
    $blogPost = BlogPost::factory()->create([
        'author_id' => $this->admin->id,
        'tags' => ['lama'],
    ]);

    $this->actingAs($this->admin)
        ->put(route('admin.blog-posts.update', $blogPost), [
            'title' => 'Judul Baru',
            'slug' => $blogPost->slug,
            'tags' => json_encode(['baru', 'kedua']),
            'content' => json_encode([
                ['type' => 'text', 'data' => ['text' => 'Isi baru']],
            ]),
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'))
        ->assertSessionHasNoErrors();

    expect($blogPost->fresh()->tags)->toBe(['baru', 'kedua']);
});

test('the blog editor is the shared block editor, not a JSON textarea', function () {
    $blogPost = BlogPost::factory()->create(['author_id' => $this->admin->id]);

    $this->actingAs($this->admin)
        ->get(route('admin.blog-posts.edit', $blogPost))
        ->assertOk()
        ->assertSee('data-block-editor', false)
        ->assertSee('name="content[id]"', false)
        ->assertSee('previewUrl', false)
        ->assertDontSee('<textarea id="content"', false);
});

test('the blog block editor strips fields the block does not declare', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => 'Blok Bersih',
            'slug' => 'blok-bersih',
            'content' => json_encode([
                ['type' => 'text', 'data' => ['text' => 'Aman', 'script' => '<script>alert(1)</script>']],
            ]),
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $post = BlogPost::query()->where('slug', 'blok-bersih')->firstOrFail();

    expect($post->content[0]['data'])->toBe(['text' => 'Aman']);
});

test('the blog preview renders the detail variant server-side', function () {
    $html = $this->actingAs($this->admin)
        ->postJson(route('admin.blog-posts.preview'), [
            'content_blocks' => json_encode([
                ['type' => 'text', 'data' => ['text' => 'Pratinjau artikel']],
            ]),
        ])
        ->assertOk()
        ->json('html');

    expect($html)->toContain('Pratinjau artikel');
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
        ->assertSessionHasErrors('content.id');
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
