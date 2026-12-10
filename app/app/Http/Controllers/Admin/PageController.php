<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Rules\ValidContentBlocks;
use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;
use App\Support\Translations;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::ordered()->paginate(15);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create-edit', [
            'page' => null,
            'types' => (new BlockRegistry)->getTypes(),
            'blocks' => $this->emptyBlocks(),
            'translations' => $this->emptyTranslations(),
        ]);
    }

    public function store(Request $request)
    {
        $blocks = $this->blockRules();

        $validated = $request->validate($this->rules($blocks));

        $page = Page::create([
            // title is NOT NULL in the database, so the Indonesian value goes
            // in at insert time; applyTranslations then fills the rest.
            'title' => $this->filled($validated['title']),
            'slug' => $validated['slug'],
            'status' => $validated['status'] ?? Status::DRAFT->value,
            'published_at' => $validated['published_at'] ?? null,
            'og_image' => $validated['og_image'] ?? null,
        ]);

        $this->applyTranslations($page, $validated, $blocks, $request);
        $page->save();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dibuat.');
    }

    public function show(Page $page)
    {
        $renderedContent = app(BlockRenderer::class)->render($page->contentBlocks());

        return view('admin.pages.show', compact('page', 'renderedContent'));
    }

    public function edit(Page $page)
    {
        $blocks = [];

        foreach (Translations::LOCALES as $locale) {
            // Each locale gets its own editor, so switching tabs never mixes
            // one language's blocks into the other.
            $blocks[$locale] = $page->contentBlocksFor($locale);
        }

        return view('admin.pages.create-edit', [
            'page' => $page,
            'types' => (new BlockRegistry)->getTypes(),
            'blocks' => $blocks,
            'translations' => [
                'title' => $page->getTranslations('title'),
                'excerpt' => $page->getTranslations('excerpt'),
                'meta_title' => $page->getTranslations('meta_title'),
                'meta_description' => $page->getTranslations('meta_description'),
            ],
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $blocks = $this->blockRules();

        $validated = $request->validate($this->rules($blocks, $page));

        $page->update([
            'slug' => $validated['slug'],
            'status' => $validated['status'] ?? $page->status->value,
            'published_at' => $validated['published_at'] ?? null,
            'og_image' => $validated['og_image'] ?? null,
        ]);

        $this->applyTranslations($page, $validated, $blocks, $request);
        $page->save();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }

    /**
     * Render content blocks server-side using the same block views as the
     * public frontend, so the editor preview always matches the final render.
     */
    public function preview(Request $request)
    {
        $blocksRule = new ValidContentBlocks;

        $request->validate([
            'content_blocks' => ['nullable', 'string', $blocksRule],
        ]);

        return response()->json([
            'html' => app(BlockRenderer::class)->render($blocksRule->normalized() ?? []),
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
            $rules[$locale] = new ValidContentBlocks;
        }

        return $rules;
    }

    /**
     * @param  array<string, ValidContentBlocks>  $blocks
     * @return array<string, mixed>
     */
    private function rules(array $blocks, ?Page $page = null): array
    {
        $rules = [
            'title' => ['required', 'array:id,en'],
            'title.id' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'excerpt' => ['nullable', 'array:id,en'],
            'excerpt.*' => ['nullable', 'string', 'max:600'],
            'meta_title' => ['nullable', 'array:id,en'],
            'meta_title.*' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array:id,en'],
            'meta_description.*' => ['nullable', 'string', 'max:1000'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => ['nullable', 'date'],
            'content_blocks' => ['nullable', 'array:id,en'],
        ];

        foreach ($blocks as $locale => $rule) {
            $rules['content_blocks.'.$locale] = ['nullable', $rule];
        }

        return $rules;
    }

    /**
     * Write the translatable columns for both locales.
     *
     * Blank values are dropped instead of stored: a locale without its own text
     * falls back to Indonesian (the same rule the Tentang and Kontak editors
     * follow), so an empty English tab never publishes an empty page.
     *
     * @param  array<string, mixed>  $validated
     * @param  array<string, ValidContentBlocks>  $blocks
     */
    private function applyTranslations(Page $page, array $validated, array $blocks, Request $request): void
    {
        foreach (['title', 'excerpt', 'meta_title', 'meta_description'] as $field) {
            $page->setTranslations($field, $this->filled($validated[$field] ?? []));
        }

        if (! $request->has('content_blocks')) {
            return;
        }

        $map = [];

        foreach (Translations::LOCALES as $locale) {
            if (! $request->has('content_blocks.'.$locale)) {
                continue;
            }

            $normalized = $blocks[$locale]->normalized() ?? [];

            if ($normalized !== []) {
                $map[$locale] = $normalized;
            }
        }

        // An empty map means every locale was cleared, which is a valid state
        // for a page that only carries a title.
        $page->setTranslations('content_blocks', $map);
    }

    /**
     * Drop blank strings so Spatie's fallback (not an empty string) serves the
     * missing locale.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function filled(array $values): array
    {
        return array_filter($values, fn ($value) => is_string($value) ? trim($value) !== '' : $value !== null);
    }

    /**
     * @return array<string, array<int, array{id: string, type: string, data: array<string, mixed>}>>
     */
    private function emptyBlocks(): array
    {
        return array_fill_keys(Translations::LOCALES, []);
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function emptyTranslations(): array
    {
        return array_fill_keys(
            ['title', 'excerpt', 'meta_title', 'meta_description'],
            array_fill_keys(Translations::LOCALES, ''),
        );
    }
}
