<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MediaUploadRequest;
use App\Support\MediaTargets;
use Illuminate\Http\RedirectResponse;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    /**
     * Attach one uploaded image to a content record.
     *
     * The model class is never taken from the request: the request names an
     * allowlisted key, and this controller resolves the class from the map.
     */
    public function store(MediaUploadRequest $request): RedirectResponse
    {
        $target = MediaTargets::get($request->string('target')->toString());

        abort_if($target === null, 404);

        $model = $target['model']::query()->findOrFail($request->integer('target_id'));

        $model->addMediaFromRequest('file')
            ->toMediaCollection($request->string('collection')->toString());

        return back()->with('status', 'Gambar berhasil diunggah.');
    }

    /**
     * Remove an image. Deleting is limited to media attached to an allowlisted
     * model so this route cannot be used as a generic media-destroy endpoint.
     */
    public function destroy(Media $media): RedirectResponse
    {
        $allowed = array_map(fn (array $target): string => $target['model'], MediaTargets::all());

        abort_unless(in_array($media->model_type, $allowed, true), 404);

        $media->delete();

        return back()->with('status', 'Gambar dihapus.');
    }
}
