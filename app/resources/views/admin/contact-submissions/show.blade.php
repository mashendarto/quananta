<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pemuasan Kontak', 'url' => route('admin.contact-submissions.index')], ['label' => $contactSubmission->name, 'url' => null]]">
    <x-slot:title>{{ $contactSubmission->name }} - Pemuasan Kontak</x-slot:title>

    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $contactSubmission->name }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $contactSubmission->email }}</p>
            </div>
            @if (isset($isEditing) && $isEditing)
                <div class="flex gap-3">
                    <a href="{{ route('admin.contact-submissions.index') }}"
                       class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        Batal
                    </a>
                </div>
            @else
                <div class="flex gap-3">
                    <a href="{{ route('admin.contact-submissions.edit', $contactSubmission) }}"
                       class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        Update Status
                    </a>
                    <form action="{{ route('admin.contact-submissions.destroy', $contactSubmission) }}" method="POST" class="inline"
                          x-data
                          @submit="if (!confirm('Yakin ingin menghapus pemuasan ini?')) $event.preventDefault()">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6">
            <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg p-3">
                <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pesan</h2>
                <div class="prose dark:prose-invert max-w-none whitespace-pre-wrap">{{ $contactSubmission->message }}</div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aktivitas Terbaru</h2>
                @if ($contactSubmission->activitiesAsSubject()->exists())
                    <div class="space-y-3">
                        @foreach ($contactSubmission->activitiesAsSubject()->latest()->take(10)->get() as $activity)
                            <div class="border-l-2 border-indigo-500 pl-4 py-2">
                                <p class="text-sm text-gray-900 dark:text-white">{{ $activity->description }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada aktivitas.</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            @if (isset($isEditing) && $isEditing)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <form action="{{ route('admin.contact-submissions.update', $contactSubmission) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                            <select id="status" name="status" required
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                                <option value="new" {{ (old('status', $contactSubmission->status?->value ?? 'new') === 'new') ? 'selected' : '' }}>Baru</option>
                                <option value="contacted" {{ (old('status', $contactSubmission->status?->value ?? 'new') === 'contacted') ? 'selected' : '' }}>Dihubungi</option>
                                <option value="qualified" {{ (old('status', $contactSubmission->status?->value ?? 'new') === 'qualified') ? 'selected' : '' }}>Terkualifikasi</option>
                                <option value="proposal" {{ (old('status', $contactSubmission->status?->value ?? 'new') === 'proposal') ? 'selected' : '' }}>Proposal</option>
                                <option value="won" {{ (old('status', $contactSubmission->status?->value ?? 'new') === 'won') ? 'selected' : '' }}>Menang</option>
                                <option value="lost" {{ (old('status', $contactSubmission->status?->value ?? 'new') === 'lost') ? 'selected' : '' }}>Kalah</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan Internal</label>
                            <textarea id="notes" name="notes" rows="4"
                                      class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                      placeholder="Tulis catatan internal untuk tim sales...">{{ old('notes', $contactSubmission->notes ?? '') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ditugaskan ke</label>
                            <select id="assigned_to" name="assigned_to"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                                <option value="">-- Pilih --</option>
                                @foreach (\App\Models\User::all() as $user)
                                    <option value="{{ $user->id }}" {{ (old('assigned_to', $contactSubmission->assigned_to) == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="responded_at" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Balasan</label>
                            <input type="datetime-local" id="responded_at" name="responded_at" value="{{ old('responded_at', $contactSubmission->responded_at ? $contactSubmission->responded_at->format('Y-m-d\TH:i') : '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            @error('responded_at')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                            <a href="{{ route('admin.contact-submissions.show', $contactSubmission) }}"
                               class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-colors">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi</h2>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    @if($contactSubmission->status === \App\Enums\LeadStatus::NEW)
                                        bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-200
                                    @elseif($contactSubmission->status === \App\Enums\LeadStatus::CONTACTED)
                                        bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200
                                    @elseif($contactSubmission->status === \App\Enums\LeadStatus::QUALIFIED)
                                        bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-200
                                    @elseif($contactSubmission->status === \App\Enums\LeadStatus::PROPOSAL)
                                        bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-200
                                    @elseif($contactSubmission->status === \App\Enums\LeadStatus::WON)
                                        bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                    @elseif($contactSubmission->status === \App\Enums\LeadStatus::LOST)
                                        bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200
                                    @else
                                        bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                    @endif">
                                    {{ $contactSubmission->status?->label() }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Nama</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contactSubmission->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white"><a href="mailto:{{ $contactSubmission->email }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">{{ $contactSubmission->email }}</a></dd>
                        </div>
                        @if ($contactSubmission->phone)
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Telepon</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white"><a href="tel:{{ $contactSubmission->phone }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">{{ $contactSubmission->phone }}</a></dd>
                            </div>
                        @endif
                        @if ($contactSubmission->company)
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Perusahaan</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contactSubmission->company }}</dd>
                            </div>
                        @endif
                        @if ($contactSubmission->service_interest)
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Layanan Minat</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contactSubmission->service_interest }}</dd>
                            </div>
                        @endif
                        @if ($contactSubmission->notes)
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Catatan</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white whitespace-pre-wrap">{{ $contactSubmission->notes }}</dd>
                            </div>
                        @endif
                        @if ($contactSubmission->assigned_to)
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Ditugaskan ke</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contactSubmission->assignee->name ?? 'Tidak diketahui' }}</dd>
                            </div>
                        @endif
                        @if ($contactSubmission->responded_at)
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Tanggal Balasan</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contactSubmission->responded_at->format('d M Y H:i') }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Diterima</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $contactSubmission->created_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>