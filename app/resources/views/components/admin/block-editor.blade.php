@props([
    'types' => [],
    'initialBlocks' => [],
    'name' => 'content_blocks',
    'previewUrl' => route('admin.pages.preview'),
])

<div
    x-data="blockEditor({{ Js::from($initialBlocks) }}, {{ Js::from($types) }}, {{ Js::from(['previewUrl' => $previewUrl]) }})"
    data-block-editor
    class="space-y-4"
    x-effect="syncPayload(); schedulePreview()"
>
    <input type="hidden" name="{{ $name }}" x-ref="json" value="{{ json_encode($initialBlocks) }}">

    {{-- Palette: add new blocks, grouped by category --}}
    <div class="bg-gray-50 dark:bg-gray-900/40 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Tambah Blok</p>
        <div class="space-y-3">
            @php
                $grouped = collect($types)
                    ->map(fn ($definition, $name) => $definition + ['type' => $name])
                    ->groupBy('category');
            @endphp
            @foreach ($grouped as $category => $categoryTypes)
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2">{{ $category }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($categoryTypes as $definition)
                            <button
                                type="button"
                                @click="addBlock('{{ $definition['type'] }}')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-700 dark:hover:bg-indigo-900/40 dark:hover:text-indigo-300 transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                {{ $definition['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Live preview toggle: renders server-side with the same block views as the frontend --}}
    <div class="flex items-center gap-3">
        <button
            type="button"
            data-preview-toggle
            @click="togglePreview()"
            :aria-pressed="showPreview"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm rounded-lg border transition"
            :class="showPreview
                ? 'bg-indigo-600 border-indigo-600 text-white hover:bg-indigo-500'
                : 'bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-700 dark:hover:bg-indigo-900/40 dark:hover:text-indigo-300'"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            Pratinjau
        </button>

        <span x-show="previewLoading" class="text-xs text-gray-400 dark:text-gray-500" x-cloak>Memuat pratinjau&hellip;</span>
    </div>

    <div
        data-preview-panel
        x-show="showPreview"
        x-cloak
        class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden bg-white dark:bg-gray-800"
    >
        <div class="flex items-center justify-between px-4 py-2 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Pratinjau Halaman</p>
        </div>

        <p x-show="previewError" x-cloak class="px-4 py-3 text-sm text-red-600 dark:text-red-400" x-text="previewError"></p>

        <div x-show="! previewError && isEmpty" x-cloak class="px-4 py-12 text-center text-sm text-gray-400 dark:text-gray-500">
            Belum ada blok untuk dipratinjau.
        </div>

        <div class="preview-canvas detail-prose max-h-[600px] overflow-y-auto" x-html="previewHtml"></div>
    </div>

    {{-- Block list --}}
    <div class="space-y-3" aria-label="Daftar blok konten">
        <template x-if="isEmpty">
            <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center">
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    Belum ada blok. Tambahkan blok pertama Anda dari panel di atas.
                </p>
            </div>
        </template>

        <template x-for="(block, index) in blocks" :key="block.id">
            <div
                class="bg-white dark:bg-gray-800 border rounded-lg transition"
                :class="dragOverIndex === index && dragIndex !== null ? 'border-indigo-400 ring-2 ring-indigo-200 dark:ring-indigo-900' : 'border-gray-200 dark:border-gray-700'"
                draggable="true"
                @dragstart="onDragStart(index, $event)"
                @dragover="onDragOver(index, $event)"
                @dragleave="onDragLeave()"
                @drop="onDrop(index, $event)"
            >
                <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700 cursor-move">
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white" x-text="blockLabel(block.type)"></span>
                    <span class="text-xs text-gray-400" x-text="'#' + (index + 1)"></span>

                    <span class="ml-auto flex items-center gap-1">
                        <button
                            type="button"
                            @click="moveUp(index)"
                            :disabled="index === 0"
                            class="p-1.5 rounded text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:text-indigo-300 dark:hover:bg-gray-700 disabled:opacity-30 disabled:cursor-not-allowed transition"
                            :aria-label="'Naikkan blok ' + blockLabel(block.type)"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="moveDown(index)"
                            :disabled="index === blocks.length - 1"
                            class="p-1.5 rounded text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:text-indigo-300 dark:hover:bg-gray-700 disabled:opacity-30 disabled:cursor-not-allowed transition"
                            :aria-label="'Turunkan blok ' + blockLabel(block.type)"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="toggleExpanded(block.id)"
                            class="p-1.5 rounded text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:text-indigo-300 dark:hover:bg-gray-700 transition"
                            :aria-expanded="isExpanded(block.id)"
                            aria-label="Buka atau tutup pengaturan blok"
                        >
                            <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" :class="isExpanded(block.id) ? 'rotate-180' : ''">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="removeBlock(index)"
                            class="p-1.5 rounded text-gray-500 hover:text-red-600 hover:bg-red-50 dark:hover:text-red-300 dark:hover:bg-gray-700 transition"
                            :aria-label="'Hapus blok ' + blockLabel(block.type)"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </span>
                </div>

                <div x-show="isExpanded(block.id)" x-collapse class="px-4 py-4 space-y-4">
                    <template x-for="field in fieldsFor(block.type)" :key="field.name">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" x-text="field.label"></label>
                            <textarea
                                x-show="field.type === 'textarea'"
                                rows="4"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                x-model="blocks[index].data[field.name]"
                            ></textarea>
                            <input
                                x-show="field.type === 'text' || field.type === 'url'"
                                :type="field.type === 'url' ? 'url' : 'text'"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                x-model="blocks[index].data[field.name]"
                            >
                            <input
                                x-show="field.type === 'number'"
                                type="number"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                x-model="blocks[index].data[field.name]"
                            >

                            {{-- Media field: URL input plus the shared library picker.
                                 Rendered with x-if (not x-show) so the preview image
                                 only exists for media fields; otherwise every other
                                 field would set an <img src> to its own text value. --}}
                            <template x-if="field.type === 'media'">
                            <div class="flex items-start gap-3">
                                <div class="flex h-16 w-24 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-600 dark:bg-gray-900/40">
                                    <template x-if="blocks[index].data[field.name]">
                                        <img :src="blocks[index].data[field.name]" alt="" class="h-full w-full object-cover">
                                    </template>
                                </div>

                                <div class="min-w-0 flex-1 space-y-2">
                                    <input
                                        type="text"
                                        class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                        placeholder="/storage/media/… atau https://…"
                                        x-model="blocks[index].data[field.name]"
                                    >
                                    <button
                                        type="button"
                                        @click="$dispatch('media-picker:open', { apply: (item) => { blocks[index].data[field.name] = item.url; if (! blocks[index].data.alt && item.alt) { blocks[index].data.alt = item.alt } }, trigger: $el })"
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Pilih dari pustaka
                                    </button>
                                </div>
                            </div>
                            </template>

                            {{-- Gallery field: repeatable image items. --}}
                            <template x-if="field.type === 'gallery'">
                            <div class="space-y-3">
                                <template x-for="(item, itemIndex) in (Array.isArray(blocks[index].data[field.name]) ? blocks[index].data[field.name] : [])" :key="itemIndex">
                                    <div class="flex items-start gap-3 rounded-lg border border-gray-200 p-3 dark:border-gray-600">
                                        <img :src="item.url" alt="" x-show="item.url"
                                             class="h-16 w-24 shrink-0 rounded-lg bg-gray-100 object-cover dark:bg-gray-900">

                                        <div class="min-w-0 flex-1 space-y-2">
                                            <input
                                                type="text"
                                                class="block w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                placeholder="URL gambar"
                                                x-model="item.url"
                                            >
                                            <input
                                                type="text"
                                                class="block w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                placeholder="Teks alternatif"
                                                x-model="item.alt"
                                            >
                                            <input
                                                type="text"
                                                class="block w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                                placeholder="Keterangan (opsional)"
                                                x-model="item.caption"
                                            >
                                        </div>

                                        <button
                                            type="button"
                                            @click="blocks[index].data[field.name].splice(itemIndex, 1)"
                                            class="rounded-lg p-1.5 text-gray-500 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 dark:hover:bg-gray-700 dark:hover:text-red-300"
                                            aria-label="Hapus gambar dari galeri"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                <button
                                    type="button"
                                    :disabled="(Array.isArray(blocks[index].data[field.name]) ? blocks[index].data[field.name] : []).length >= 12"
                                    @click="$dispatch('media-picker:open', { apply: (item) => { if (! Array.isArray(blocks[index].data[field.name])) { blocks[index].data[field.name] = [] } blocks[index].data[field.name].push({ url: item.url, alt: item.alt ?? '', caption: '' }) }, trigger: $el })"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-dashed border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:border-indigo-400 hover:bg-indigo-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-40 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah gambar
                                </button>

                                <p class="text-xs text-gray-500 dark:text-gray-400">Maksimal 12 gambar. Keterangan tampil di bawah tiap gambar.</p>
                            </div>
                            </template>
                        </div>
                    </template>

                    <p x-show="fieldsFor(block.type).length === 0" class="text-sm text-gray-400 dark:text-gray-500 italic">
                        Blok ini tidak memiliki pengaturan.
                    </p>
                </div>
            </div>
        </template>
    </div>

    @php
        // `content_blocks[id]` reports as `content_blocks.id`, and so on.
        $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    @endphp

    @error($errorKey)
        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror

    @error('content_blocks')
        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
