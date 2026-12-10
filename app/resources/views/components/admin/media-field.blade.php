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
@endphp

<div>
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
        </form>

        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ $hint ?? 'JPEG, PNG, atau WebP. Maksimal 5 MB, 200–4000 piksel per sisi.' }}
        </p>
    @endif

    @error('file')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
