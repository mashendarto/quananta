<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\User;
use App\Rules\ValidContentBlocks;
use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;
use App\Support\LocaleForm;
use App\Support\Translations;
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

    /**
     * Columns edited in one tab per language. The body (`content`) is handled
     * separately because it is a block payload.
     */
    private const LOCALIZED_FIELDS = ['title', 'excerpt', 'category', 'meta_title', 'meta_description'];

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
            'blocks' => $this->oldBlocks(),
            'authors' => $this->authors(),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeTags($request);
        LocaleForm::normalize($request, [...self::LOCALIZED_FIELDS, 'content']);

        $rules = $this->blockRules();

        $validated = $request->validate($this->rules($rules));

        $blogPost = new BlogPost(collect($validated)->only(['slug', 'tags', 'published_at'])->all());

        $blogPost->title = LocaleForm::filled($validated['title'])['id'];
        $blogPost->author_id = $validated['author_id'] ?? auth()->id();

        if (isset($validated['status'])) {
            $blogPost->status = $validated['status'];
        }

        $this->applyTranslations($blogPost, $validated, $rules, $request);
        $blogPost->save();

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
            'blocks' => $this->oldBlocks($blogPost),
            'authors' => $this->authors(),
        ]);
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $this->normalizeTags($request);
        LocaleForm::normalize($request, [...self::LOCALIZED_FIELDS, 'content']);

        $rules = $this->blockRules();

        $validated = $request->validate($this->rules($rules, $blogPost));

        $blogPost->fill(collect($validated)->only(['slug', 'tags', 'published_at'])->all());

        if (! empty($validated['author_id'])) {
            $blogPost->author_id = $validated['author_id'];
        }

        if (isset($validated['status'])) {
            $blogPost->status = $validated['status'];
        }

        $this->applyTranslations($blogPost, $validated, $rules, $request);
        $blogPost->save();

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
     * One validation rule per locale, so a malformed block in the English tab
     * reports against that tab and cannot borrow the Indonesian payload.
     *
     * @return array<string, ValidContentBlocks>
     */
    private function blockRules(): array
    {
        $rules = [];

        foreach (Translations::LOCALES as $locale) {
            $rules[$locale] = new ValidContentBlocks(allowedTypes: self::CONTENT_BLOCKS);
        }

        return $rules;
    }

    /**
     * @param  array<string, ValidContentBlocks>  $blocks
     * @return array<string, mixed>
     */
    private function rules(array $blocks, ?BlogPost $blogPost = null): array
    {
        $rules = [
            'title' => ['required', 'array:id,en'],
            'title.id' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($blogPost?->id)],
            'excerpt' => ['nullable', 'array:id,en'],
            'excerpt.*' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'array:id,en'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:100'],
            'category' => ['nullable', 'array:id,en'],
            'category.*' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'array:id,en'],
            'meta_title.*' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array:id,en'],
            'meta_description.*' => ['nullable', 'string', 'max:500'],
            'author_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => ['nullable', 'date', 'before_or_now'],
        ];

        foreach ($blocks as $locale => $rule) {
            $rules['content.'.$locale] = ['nullable', $rule];
        }

        return $rules;
    }

    /**
     * Write the translatable columns for both locales. Blank values are
     * dropped so the fallback locale serves the missing language.
     *
     * @param  array<string, mixed>  $validated
     * @param  array<string, ValidContentBlocks>  $blocks
     */
    private function applyTranslations(BlogPost $blogPost, array $validated, array $blocks, Request $request): void
    {
        foreach (self::LOCALIZED_FIELDS as $field) {
            if ($request->has($field)) {
                $blogPost->setTranslations($field, LocaleForm::filled($validated[$field] ?? []));
            }
        }

        if ($request->has('content')) {
            $blogPost->setTranslations('content', LocaleForm::blockMap($request, $blocks, 'content'));
        }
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
     * Initial blocks per locale: the flashed payload first (so a failed save
     * keeps the editor state), then what is actually stored for that language.
     *
     * @return array<string, array<int, array{id?: string, type: string, data: array<string, mixed>}>>
     */
    private function oldBlocks(?BlogPost $blogPost = null): array
    {
        $blocks = [];

        foreach (Translations::LOCALES as $locale) {
            $old = old('content.'.$locale);

            if (is_string($old) && $old !== '') {
                $decoded = json_decode($old, true);
                $blocks[$locale] = is_array($decoded) ? array_values($decoded) : [];

                continue;
            }

            if (is_array($old)) {
                $blocks[$locale] = array_values($old);

                continue;
            }

            $blocks[$locale] = $blogPost?->contentBlocksFor($locale) ?? [];
        }

        return $blocks;
    }
}
