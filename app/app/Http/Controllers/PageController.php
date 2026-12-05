<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\Blocks\BlockRenderer;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug): View
    {
        $page = Page::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        // Render konten blok menggunakan shared service
        $renderedContent = app(BlockRenderer::class)->render($page->content_blocks ?? []);

        return view('pages.show', [
            'page' => $page,
            'renderedContent' => $renderedContent,
        ]);
    }
}
