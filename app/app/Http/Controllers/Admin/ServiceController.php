<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\Blocks\BlockRenderer;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::ordered()->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create-edit');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'status' => 'in:draft,published,active,pending,archived,rejected',
            'published_at' => 'nullable|date|before_or_now',
        ]);

        $service = Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dibuat.');
    }

    public function show(Service $service)
    {
        $renderedContent = app(BlockRenderer::class)->render($service->full_content ?? []);

        return view('admin.services.show', compact('service', 'renderedContent'));
    }

    public function edit(Service $service)
    {
        return view('admin.services.create-edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,'.$service->id,
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'status' => 'in:draft,published,active,pending,archived,rejected',
            'published_at' => 'nullable|date|before_or_now',
        ]);

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
