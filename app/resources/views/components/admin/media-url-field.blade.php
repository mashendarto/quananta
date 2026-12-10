{{--
    One image URL field, with a preview and the shared library picker.

    The visible text input has no name: the hidden input carries the submitted
    value, so pasting an external URL and picking a library file use the same
    column and the same validation.
--}}
@props([
    'name',
    'label' => 'Gambar',
    'value' => '',
    'hint' => null,
])

@php
    $id = 'media-url-'.str_replace(['[', ']', '.'], '-', $name);
@endphp

<div x-data="{ url: @js((string) $value) }" class="space-y-2">
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label>

    <div class="flex items-start gap-4">
        <div class="flex h-20 w-32 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-900/40">
            <template x-if="url">
                <img :src="url" alt="" class="h-full w-full object-cover">
            </template>
            <svg x-show="! url" x-cloak class="h-6 w-6 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>

        <div class="min-w-0 flex-1 space-y-2">
            <input type="hidden" name="{{ $name }}" :value="url">

            <input
                type="text"
                id="{{ $id }}"
                x-model="url"
                placeholder="/storage/media/… atau https://…"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="$dispatch('media-picker:open', { apply: (item) => { url = item.url }, trigger: $el })"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Pilih dari pustaka
                </button>

                <button
                    type="button"
                    x-show="url"
                    x-cloak
                    @click="url = ''"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 dark:text-red-400 dark:hover:bg-red-900/30"
                >
                    Hapus gambar
                </button>
            </div>
        </div>
    </div>

    <p class="text-xs text-gray-500 dark:text-gray-400">
        {{ $hint ?? 'Kosongkan untuk memakai gambar default situs.' }}
    </p>

    @error($name)
        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>