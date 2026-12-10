<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Rules\ValidContentBlocks;
use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;
use App\Support\LocaleForm;
use App\Support\Translations;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    /**
     * Block types a service page can render. The detail page lays content out
     * inside a prose column, so layout-level blocks (hero, cta, testimonial)
     * are not offered here.
     */
    private const CONTENT_BLOCKS = ['text', 'heading', 'list', 'image', 'divider', 'accordion', 'stats'];

    /**
     * Columns edited in one tab per language.
     */
    private const LOCALIZED_FIELDS = ['title', 'short_description', 'meta_title', 'meta_description'];

    public function index()
    {
        $services = Service::ordered()->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create-edit', [
            'service' => null,
            'types' => $this->blockTypes(),
            'blocks' => $this->emptyBlocks(),
        ]);
    }

    public function store(Request $request)
    {
        LocaleForm::normalize($request, [...self::LOCALIZED_FIELDS, 'content_blocks']);

        $rules = $this->blockRules();

        $validated = $request->validate($this->rules($rules));

        $service = new Service([
            'title' => LocaleForm::filled($validated['title'])['id'],
            'slug' => $validated['slug'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'published_at' => $validated['published_at'] ?? null,
        ]);

        if (isset($validated['status'])) {
            $service->status = $validated['status'];
        }

        $this->applyTranslations($service, $validated, $rules, $request);
        $service->save();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dibuat.');
    }

    public function show(Service $service)
    {
        $renderedContent = app(BlockRenderer::class)->render($service->contentBlocks());

        return view('admin.services.show', compact('service', 'renderedContent'));
    }

    public function edit(Service $service)
    {
        return view('admin.services.create-edit', [
            'service' => $service,
            'types' => $this->blockTypes(),
            'blocks' => $this->blocksByLocale($service),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        LocaleForm::normalize($request, [...self::LOCALIZED_FIELDS, 'content_blocks']);

        $rules = $this->blockRules();

        $validated = $request->validate($this->rules($rules, $service));

        $service->fill([
            'slug' => $validated['slug'] ?? $service->slug,
            'icon' => $validated['icon'] ?? null,
            'published_at' => $validated['published_at'] ?? null,
        ]);

        if (isset($validated['status'])) {
            $service->status = $validated['status'];
        }

        $this->applyTranslations($service, $validated, $rules, $request);
        $service->save();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * Render the submitted blocks server-side with the same views the public
     * service page uses, so the editor preview matches the final render.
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
    private function rules(array $blocks, ?Service $service = null): array
    {
        $rules = [
            'title' => ['required', 'array:id,en'],
            'title.id' => ['required', 'string', 'max:255'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($service?->id)],
            'short_description' => ['nullable', 'array:id,en'],
            'short_description.*' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'array:id,en'],
            'meta_title.*' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array:id,en'],
            'meta_description.*' => ['nullable', 'string', 'max:5000'],
            'content_blocks' => ['nullable', 'array:id,en'],
        ];

        foreach ($blocks as $locale => $rule) {
            $rules['content_blocks.'.$locale] = ['nullable', $rule];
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
    private function applyTranslations(Service $service, array $validated, array $blocks, Request $request): void
    {
        foreach (self::LOCALIZED_FIELDS as $field) {
            if ($request->has($field)) {
                $service->setTranslations($field, LocaleForm::filled($validated[$field] ?? []));
            }
        }

        if ($request->has('content_blocks')) {
            $service->setTranslations('full_content', LocaleForm::blockMap($request, $blocks, 'content_blocks'));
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
     * @return array<string, array<int, array{id: string, type: string, data: array<string, mixed>}>>
     */
    private function blocksByLocale(Service $service): array
    {
        $blocks = [];

        foreach (Translations::LOCALES as $locale) {
            $blocks[$locale] = $service->contentBlocksFor($locale);
        }

        return $blocks;
    }

    /**
     * @return array<string, array<int, array{id: string, type: string, data: array<string, mixed>}>>
     */
    private function emptyBlocks(): array
    {
        return array_fill_keys(Translations::LOCALES, []);
    }
}
