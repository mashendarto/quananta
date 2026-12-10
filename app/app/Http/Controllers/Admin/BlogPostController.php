<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\User;
use App\Rules\ValidContentBlocks;
use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class BlogPostController extends Controller
{
    /**
     * The post body renders inside the prose column of the detail page
     * (`BlockRenderer::render(..., 'detail')`), so the layout-level blocks
     * (hero, cta, testimonial) are not offered here.
     */
    private const CONTENT_BLOCKS = ['text', 'heading', 'list', 'image', 'divider', 'accordion', 'stats'];

    public function index()
    {
        $blogPosts = BlogPost::with('author')->ordered()->paginate(15);

        return view('admin.blog-posts.index', compact('blogPosts'));
    }

    public function create()
    {
        return view('admin.blog-posts.create-edit', [
            'blogPost' => null,
            'types' => $this->blockTypes(),
            'initialBlocks' => $this->oldBlocks(),
            'authors' => $this->authors(),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeTags($request);

        $blocksRule = new ValidContentBlocks(allowedTypes: self::CONTENT_BLOCKS);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug',
            'excerpt' => 'nullable|string',
            'content' => ['nullable', $blocksRule],
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
            'category' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date|before_or_now',
        ]);

        $validated['author_id'] = $validated['author_id'] ?? auth()->id();
        $validated['content'] = $blocksRule->normalized() ?? [];

        BlogPost::create($validated);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Postingan blog berhasil dibuat.');
    }

    public function show(BlogPost $blogPost)
    {
        $blogPost->load('author');

        return view('admin.blog-posts.show', compact('blogPost'));
    }

    public function edit(BlogPost $blogPost)
    {
        return view('admin.blog-posts.create-edit', [
            'blogPost' => $blogPost,
            'types' => $this->blockTypes(),
            'initialBlocks' => $this->oldBlocks() ?: $blogPost->contentBlocks(),
            'authors' => $this->authors(),
        ]);
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $this->normalizeTags($request);

        $blocksRule = new ValidContentBlocks(allowedTypes: self::CONTENT_BLOCKS);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug,'.$blogPost->id,
            'excerpt' => 'nullable|string',
            'content' => ['nullable', $blocksRule],
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
            'category' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date|before_or_now',
        ]);

        if (empty($validated['author_id'])) {
            unset($validated['author_id']);
        }

        $validated['content'] = $blocksRule->normalized() ?? [];

        $blogPost->update($validated);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Postingan blog berhasil diperbarui.');
    }

    public function destroy(BlogPost $blogPost)
    {
        // Delete featured image media if exists
        if ($blogPost->hasMedia('featured_image')) {
            $blogPost->clearMediaCollection('featured_image');
        }

        $blogPost->delete();

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Postingan blog berhasil dihapus.');
    }

    /**
     * Render the submitted blocks with the same detail variant the public post
     * uses, so the preview matches the published page.
     */
    public function preview(Request $request)
    {
        $blocksRule = new ValidContentBlocks(allowedTypes: self::CONTENT_BLOCKS);

        $request->validate([
            'content_blocks' => ['nullable', 'string', $blocksRule],
        ]);

        return response()->json([
            'html' => app(BlockRenderer::class)->render($blocksRule->normalized() ?? [], 'detail'),
        ]);
    }

    /**
     * The form edits tags as a JSON textarea, so a submitted string has to be
     * decoded before the array rule sees it. An invalid string is left alone on
     * purpose, which makes the rule reject it with a clear message.
     */
    private function normalizeTags(Request $request): void
    {
        $tags = $request->input('tags');

        if (is_string($tags) && trim($tags) !== '') {
            $decoded = json_decode($tags, true);

            if (is_array($decoded)) {
                $request->merge(['tags' => array_values($decoded)]);
            }
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function blockTypes(): array
    {
        return array_intersect_key((new BlockRegistry)->getTypes(), array_flip(self::CONTENT_BLOCKS));
    }

    /**
     * Accounts that can be credited as the article's author. Admin-only screen,
     * so any user in the install is a valid choice.
     *
     * @return Collection<int, array{id: int, name: string}>
     */
    private function authors()
    {
        return User::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (User $user): array => ['id' => $user->id, 'name' => $user->name])
            ->values();
    }

    /**
     * Initial blocks for the editor: the flashed payload first (so a failed
     * save keeps the editor state), then the stored post body.
     *
     * @return array<int, array{id?: string, type: string, data: array<string, mixed>}>
     */
    private function oldBlocks(): array
    {
        $old = old('content');

        if (is_string($old) && $old !== '') {
            $decoded = json_decode($old, true);

            return is_array($decoded) ? array_values($decoded) : [];
        }

        return is_array($old) ? array_values($old) : [];
    }
}
