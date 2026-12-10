<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Tim', 'url' => route('admin.team-members.index')], ['label' => $teamMember ? 'Edit' : 'Tambah', 'url' => null]]">
    <x-slot:title>{{ $teamMember ? 'Edit Anggota Tim' : 'Tambah Anggota Tim' }}</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $teamMember ? 'Edit Anggota Tim' : 'Tambah Anggota Tim' }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $teamMember ? 'Perbarui informasi anggota tim' : 'Buat anggota tim baru' }}</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow max-w-3xl">
        <form action="{{ $teamMember ? route('admin.team-members.update', $teamMember) : route('admin.team-members.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @if ($teamMember)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Terdapat kesalahan validasi:</p>
                    <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-300 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $teamMember->name ?? '') }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="Contoh: Budi Santoso">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug (URL)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $teamMember->slug ?? '') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="budi-santoso">
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Biarkan kosong untuk auto-generate dari nama.</p>
                @error('slug')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role and bio are shown in both languages; name is shared. --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6" x-data="{ tab: 'id' }">
                @php
                    $locales = \App\Support\Translations::LOCALES;
                    $languageNames = ['id' => 'Bahasa Indonesia', 'en' => 'English'];
                    $inputClasses = 'w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors';
                    $roles = $teamMember?->getTranslations('role') ?? [];
                    $bios = $teamMember?->getTranslations('bio') ?? [];
                @endphp

                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Peran &amp; Bio</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Peran dan bio punya versi sendiri untuk tiap bahasa.
                        </p>
                    </div>

                    <x-admin.locale-tabs label="Bahasa peran dan bio" />
                </div>

                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    Tab <span class="font-medium">EN</span> yang dikosongkan memakai versi Indonesia di
                    <span class="font-medium">/en</span>.
                </p>

                @foreach ($locales as $locale)
                    <div
                        id="panel-{{ $locale }}"
                        role="tabpanel"
                        aria-labelledby="tab-{{ $locale }}"
                        tabindex="0"
                        x-show="tab === '{{ $locale }}'"
                        x-cloak
                        class="mt-4 space-y-6 focus:outline-none"
                    >
                        <div>
                            <label for="role-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Peran / Jabatan {{ $languageNames[$locale] }}
                            </label>
                            <input type="text" id="role-{{ $locale }}" name="role[{{ $locale }}]"
                                   value="{{ old('role.'.$locale, $roles[$locale] ?? '') }}"
                                   class="{{ $inputClasses }}"
                                   placeholder="Contoh: CEO & Founder">
                            @error('role.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bio-{{ $locale }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Bio {{ $languageNames[$locale] }}
                            </label>
                            <textarea id="bio-{{ $locale }}" name="bio[{{ $locale }}]" rows="6"
                                      class="{{ $inputClasses }}"
                                      placeholder="Tulis bio singkat anggota tim...">{{ old('bio.'.$locale, $bios[$locale] ?? '') }}</textarea>
                            @error('bio.'.$locale)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                <label for="linkedin_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">URL LinkedIn</label>
                <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $teamMember->linkedin_url ?? '') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                       placeholder="https://linkedin.com/in/...">
                @error('linkedin_url')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select id="status" name="status"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    <option value="draft" {{ (old('status', $teamMember->status?->value ?? 'draft') === 'draft') ? 'selected' : '' }}>Draf</option>
                    <option value="pending" {{ (old('status', $teamMember->status?->value ?? 'draft') === 'pending') ? 'selected' : '' }}>Menunggu</option>
                    <option value="active" {{ (old('status', $teamMember->status?->value ?? 'draft') === 'active') ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ (old('status', $teamMember->status?->value ?? 'draft') === 'inactive') ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="archived" {{ (old('status', $teamMember->status?->value ?? 'draft') === 'archived') ? 'selected' : '' }}>Diarsipkan</option>
                    <option value="rejected" {{ (old('status', $teamMember->status?->value ?? 'draft') === 'rejected') ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Urutan Tampil</label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $teamMember->sort_order ?? 0) }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                @error('sort_order')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <a href="{{ route('admin.team-members.index') }}"
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                    {{ $teamMember ? 'Perbarui' : 'Buat' }}
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow max-w-4xl mt-6 p-6">
        <x-admin.media-field :model="$teamMember" target="team-member" collection="photo"
                             label="Foto Profil"
                             hint="JPEG, PNG, atau WebP. Maksimal 5 MB. Rasio potret (mis. 400×500) paling pas." />
    </div>
</x-admin-layout>