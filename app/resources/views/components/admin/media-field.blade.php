@props([
    'model' => null,
    'target' => null,
    'collection' => 'featured_image',
    'label' => 'Gambar',
    'hint' => null,
])

@php
    $media = $model?->getFirstMedia($collection);
    $previewUrl = $media?->getUrl();

    // Spatie builds an absolute URL from APP_URL. Keep it root-relative so the
    // preview works on whatever host the admin is served from (and stays
    // inside the img-src 'self' CSP).
    $appUrl = rtrim((string) config('app.url'), '/');
    if ($previewUrl && $appUrl !== '' && str_starts_with($previewUrl, $appUrl.'/')) {
        $previewUrl = substr($previewUrl, strlen($appUrl));
    }
@endphp

<div x-data>
    <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</span>

    @if (! $model)
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Simpan konten ini terlebih dahulu, lalu unggah gambar dari halaman edit.
        </p>
    @else
        @if ($previewUrl)
            <div class="flex items-start gap-4 mb-3">
                <img src="{{ $previewUrl }}" alt=""
                     class="h-24 w-24 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                <form action="{{ route('admin.media.destroy', $media) }}" method="POST"
                      x-data
                      @submit="if (!confirm('Hapus gambar ini?')) $event.preventDefault()">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3 py-1.5 text-sm border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/30 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                        Hapus gambar
                    </button>
                </form>
            </div>
        @endif

        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data"
              class="flex flex-wrap items-end gap-3">
            @csrf
            <input type="hidden" name="target" value="{{ $target }}">
            <input type="hidden" name="target_id" value="{{ $model->getKey() }}">
            <input type="hidden" name="collection" value="{{ $collection }}">

            <div class="flex-1 min-w-56">
                <label for="file-{{ $target }}-{{ $collection }}"
                       class="block text-sm text-gray-600 dark:text-gray-400 mb-1">
                    {{ $previewUrl ? 'Ganti gambar' : 'Unggah gambar' }}
                </label>
                <input type="file" id="file-{{ $target }}-{{ $collection }}" name="file" required
                       accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-3 file:px-3 file:py-1.5 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer">
            </div>

            <button type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                Unggah
            </button>

            <button
                type="button"
                @click="$dispatch('media-picker:open', { apply: (item) => { $refs.assetId.value = item.id; $refs.attachForm.requestSubmit() }, trigger: $el })"
                class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors">
                Pilih dari pustaka
            </button>
        </form>

        {{-- Picking a library image copies the file into this record's
             collection, so the public page keeps its image even if the
             library entry is deleted later. --}}
        <form x-ref="attachForm" action="{{ route('admin.media-library.attach') }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="media_asset_id" x-ref="assetId">
            <input type="hidden" name="target" value="{{ $target }}">
            <input type="hidden" name="target_id" value="{{ $model->getKey() }}">
            <input type="hidden" name="collection" value="{{ $collection }}">
        </form>

        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ $hint ?? 'JPEG, PNG, atau WebP. Maksimal 5 MB, 200–4000 piksel per sisi.' }}
        </p>
    @endif

    @error('file')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
