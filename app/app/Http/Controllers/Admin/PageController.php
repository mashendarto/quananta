<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Rules\ValidContentBlocks;
use App\Services\Blocks\BlockRegistry;
use App\Services\Blocks\BlockRenderer;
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
            'initialBlocks' => [],
        ]);
    }

    public function store(Request $request)
    {
        $blocksRule = new ValidContentBlocks;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug',
            'excerpt' => 'nullable|string|max:600',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date',
            'content_blocks' => ['nullable', 'string', $blocksRule],
        ]);

        $page = Page::create(collect($validated)->except('content_blocks')->all());

        if ($blocksRule->normalized() !== null) {
            $page->content_blocks = $blocksRule->normalized();
            $page->save();
        }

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
        return view('admin.pages.create-edit', [
            'page' => $page,
            'types' => (new BlockRegistry)->getTypes(),
            'initialBlocks' => $page->contentBlocks(),
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $blocksRule = new ValidContentBlocks;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,'.$page->id,
            'excerpt' => 'nullable|string|max:600',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date',
            'content_blocks' => ['nullable', 'string', $blocksRule],
        ]);

        $page->update(collect($validated)->except('content_blocks')->all());

        if ($blocksRule->normalized() !== null) {
            $page->content_blocks = $blocksRule->normalized();
            $page->save();
        }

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
}
