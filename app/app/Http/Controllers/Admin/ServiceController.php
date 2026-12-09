<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Rules\ValidContentBlocks;
use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;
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
            'initialBlocks' => [],
        ]);
    }

    public function store(Request $request)
    {
        $blocksRule = new ValidContentBlocks(allowedTypes: self::CONTENT_BLOCKS);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'short_description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content_blocks' => ['nullable', 'string', $blocksRule],
        ]);

        $service = Service::create(collect($validated)->except('content_blocks')->all());

        if ($blocksRule->normalized() !== null) {
            $service->full_content = $blocksRule->normalized();
            $service->save();
        }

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
            'initialBlocks' => $this->initialBlocks($service),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $blocksRule = new ValidContentBlocks(allowedTypes: self::CONTENT_BLOCKS);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,'.$service->id,
            'short_description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'content_blocks' => ['nullable', 'string', $blocksRule],
        ]);

        $service->update(collect($validated)->except('content_blocks')->all());

        if ($blocksRule->normalized() !== null) {
            $service->full_content = $blocksRule->normalized();
            $service->save();
        }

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
     * @return array<string, array<string, mixed>>
     */
    private function blockTypes(): array
    {
        return array_intersect_key((new BlockRegistry)->getTypes(), array_flip(self::CONTENT_BLOCKS));
    }

    /**
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    private function initialBlocks(Service $service): array
    {
        $old = old('content_blocks');

        if (is_string($old) && $old !== '') {
            $decoded = json_decode($old, true);

            return is_array($decoded) ? array_values($decoded) : [];
        }

        return $service->contentBlocks();
    }
}
