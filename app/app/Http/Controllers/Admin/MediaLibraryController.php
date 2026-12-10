<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MediaAssetRequest;
use App\Models\MediaAsset;
use App\Support\MediaTargets;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * The reusable image library behind the media picker.
 *
 * Uploads here are *not* attached to a content record: they are files an
 * editor can pick from any form (page share image, image block, gallery item).
 * The picker still writes a plain URL into that field, so nothing downstream
 * needs to know where the file came from.
 */
class MediaLibraryController extends Controller
{
    public function index(): View
    {
        $assets = MediaAsset::query()
            ->with('media')
            ->latest('id')
            ->paginate(24);

        return view('admin.media-library.index', compact('assets'));
    }

    public function store(MediaAssetRequest $request): RedirectResponse|JsonResponse
    {
        $asset = MediaAsset::create([
            'name' => $request->string('name')->trim()->toString() ?: null,
            'alt' => $request->string('alt')->trim()->toString() ?: null,
        ]);

        $asset->addMediaFromRequest('file')->toMediaCollection('library');

        if ($request->expectsJson()) {
            return response()->json(['item' => $asset->fresh()->toPickerArray()]);
        }

        return back()->with('status', 'Gambar ditambahkan ke pustaka.');
    }

    public function update(Request $request, MediaAsset $mediaAsset): RedirectResponse
    {
        // The file is not part of this request: renaming an existing image must
        // not require re-uploading it.
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'alt' => ['nullable', 'string', 'max:255'],
        ]);

        $mediaAsset->update([
            'name' => filled($validated['name'] ?? null) ? trim($validated['name']) : null,
            'alt' => filled($validated['alt'] ?? null) ? trim($validated['alt']) : null,
        ]);

        return back()->with('status', 'Detail gambar diperbarui.');
    }

    public function destroy(MediaAsset $mediaAsset): RedirectResponse
    {
        $mediaAsset->delete();

        return back()->with('status', 'Gambar dihapus dari pustaka.');
    }

    /**
     * Copy a library file onto a content record's media collection.
     *
     * Records like a team member or a case study render their own media
     * collection, so "picking" one of those images means copying the bytes
     * into that collection. Copying (rather than referencing) keeps the
     * content intact if the library entry is deleted later.
     */
    public function attach(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'media_asset_id' => ['required', 'integer', Rule::exists('media_assets', 'id')],
            'target' => ['required', 'string', Rule::in(array_keys(MediaTargets::all()))],
            'target_id' => ['required', 'integer'],
            'collection' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    if (! MediaTargets::allowsCollection((string) $request->input('target'), (string) $value)) {
                        $fail('Koleksi media tidak dikenal untuk tipe konten ini.');
                    }
                },
            ],
        ]);

        $target = MediaTargets::get($validated['target']);
        abort_if($target === null, 404);

        $asset = MediaAsset::query()->findOrFail($validated['media_asset_id']);
        $source = $asset->getFirstMedia('library');

        abort_if($source === null, 422, 'Gambar pustaka tidak memiliki berkas.');

        $model = $target['model']::query()->findOrFail($validated['target_id']);

        $model->copyMedia($source->getPath())
            ->usingFileName($source->file_name)
            ->toMediaCollection($validated['collection']);

        return back()->with('status', 'Gambar dari pustaka dipasang.');
    }

    /**
     * Picker feed. Returns a small JSON list; the dialog never needs the whole
     * library, and the browser keeps its own filter state after the first load.
     */
    public function picker(Request $request): JsonResponse
    {
        $search = trim($request->string('q')->toString());

        $assets = MediaAsset::query()
            ->with('media')
            ->when($search !== '', function ($query) use ($search): void {
                // LOWER() keeps the search case-insensitive on every driver;
                // SQLite's LIKE is only case-insensitive for ASCII and MySQL's
                // behaviour depends on the column collation.
                $like = '%'.mb_strtolower($search).'%';

                $query->where(function ($query) use ($like): void {
                    $query->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(alt) LIKE ?', [$like]);
                });
            })
            ->latest('id')
            ->limit(60)
            ->get();

        return response()->json([
            'items' => $assets->map(fn (MediaAsset $asset): array => $asset->toPickerArray())->all(),
        ]);
    }
}
