<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');

    Storage::fake('public');

    $this->admin = User::factory()->create()->assignRole('admin');
    $this->blogPost = BlogPost::factory()->create();
});

function uploadPayload(int $postId, array $overrides = []): array
{
    return array_merge([
        'file' => UploadedFile::fake()->image('cover.png', 800, 600),
        'target' => 'blog-post',
        'target_id' => $postId,
        'collection' => 'featured_image',
    ], $overrides);
}

test('an admin can upload an image to an allowlisted collection', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id))
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $media = $this->blogPost->refresh()->getFirstMedia('featured_image');

    expect($media)->not->toBeNull()
        ->and($media->mime_type)->toBe('image/png');
});

test('an editor can upload too', function () {
    $editor = User::factory()->create()->assignRole('editor');

    $this->actingAs($editor)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id))
        ->assertSessionHasNoErrors();

    expect($this->blogPost->refresh()->getFirstMedia('featured_image'))->not->toBeNull();
});

test('guests cannot upload', function () {
    $this->post(route('admin.media.store'), uploadPayload($this->blogPost->id))
        ->assertRedirect(route('admin.login'));

    expect(Media::count())->toBe(0);
});

test('svg is rejected even though it is a valid image format', function () {
    // SVG can carry <script>, so serving one from our own origin is stored XSS.
    $svg = UploadedFile::fake()->createWithContent(
        'logo.svg',
        '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>',
    );

    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['file' => $svg]))
        ->assertSessionHasErrors('file');

    expect(Media::count())->toBe(0);
});

test('a php script renamed to .png is rejected', function () {
    // The extension says image; the bytes say otherwise. `mimetypes` checks the
    // detected type, so this must fail even though the name looks harmless.
    //
    // The payload is deliberately inert. A working one-liner (`system(...)`)
    // makes Defender quarantine the fixture's temp file on every run and raise
    // a Trojan:PHP/WebShell alert for what is only a test fixture. Only the PHP
    // open tag and the non-image bytes matter here, so keep it harmless.
    $script = UploadedFile::fake()->createWithContent('shell.png', '<?php echo "This is not an image"; ?>');

    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['file' => $script]))
        ->assertSessionHasErrors('file');

    expect(Media::count())->toBe(0);
});

test('a png with a php extension is rejected by the extension check', function () {
    $image = UploadedFile::fake()->image('cover.png', 400, 400);
    $renamed = new UploadedFile($image->getPathname(), 'cover.php', 'image/png', null, true);

    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['file' => $renamed]))
        ->assertSessionHasErrors('file');

    expect(Media::count())->toBe(0);
});

test('files over 5 MB are rejected', function () {
    $big = UploadedFile::fake()->image('huge.png', 400, 400)->size(6000);

    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['file' => $big]))
        ->assertSessionHasErrors('file');

    expect(Media::count())->toBe(0);
});

test('images smaller than the minimum dimension are rejected', function () {
    $tiny = UploadedFile::fake()->image('tiny.png', 50, 50);

    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['file' => $tiny]))
        ->assertSessionHasErrors('file');

    expect(Media::count())->toBe(0);
});

test('an unknown target key is rejected', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['target' => 'user']))
        ->assertSessionHasErrors('target');

    expect(Media::count())->toBe(0);
});

test('a collection that does not belong to the target is rejected', function () {
    // blog-post has featured_image only; gallery belongs to case studies.
    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id, ['collection' => 'gallery']))
        ->assertSessionHasErrors('collection');

    expect(Media::count())->toBe(0);
});

test('an admin can delete an uploaded image', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.media.store'), uploadPayload($this->blogPost->id))
        ->assertSessionHasNoErrors();

    $media = $this->blogPost->refresh()->getFirstMedia('featured_image');

    $this->actingAs($this->admin)
        ->delete(route('admin.media.destroy', $media))
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(Media::count())->toBe(0);
});

test('edit pages do not nest the upload form inside the content form', function () {
    // The upload control is its own <form>. Dropping it inside the edit form
    // would produce invalid HTML and the browser would silently drop one of
    // them — the upload button would submit the whole record instead.
    $pages = [
        route('admin.blog-posts.edit', $this->blogPost),
        route('admin.case-studies.edit', CaseStudy::factory()->create()),
        route('admin.team-members.edit', TeamMember::factory()->create()),
    ];

    foreach ($pages as $url) {
        $html = $this->actingAs($this->admin)->get($url)->assertOk()->getContent();

        $document = new DOMDocument;
        libxml_use_internal_errors(true);
        $document->loadHTML($html);
        libxml_clear_errors();

        $xpath = new DOMXPath($document);

        expect($xpath->query('//form//form')->length)->toBe(0, "nested form at {$url}")
            ->and($xpath->query('//form[contains(@action, "/admin/media")]')->length)->toBeGreaterThan(0, "missing upload form at {$url}");
    }
});
