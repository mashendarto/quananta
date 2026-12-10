<x-admin-layout :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Keamanan']]">
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Keamanan Akun</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-8">
            Autentikasi dua faktor (TOTP) melindungi panel admin dari password yang bocor.
        </p>

        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @if (session('recovery_codes'))
            <div class="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4 dark:border-amber-700 dark:bg-amber-950/40">
                <p class="text-sm font-semibold text-amber-900 dark:text-amber-100">
                    Simpan kode pemulihan ini sekarang.
                </p>
                <p class="mt-1 text-sm text-amber-800 dark:text-amber-200">
                    Setiap kode hanya bisa dipakai sekali, dan halaman ini tidak akan menampilkannya lagi.
                    Simpan di tempat aman (password manager), bukan di komputer yang sama.
                </p>
                <ul class="mt-3 grid grid-cols-2 gap-2 font-mono text-sm text-amber-900 dark:text-amber-100">
                    @foreach (session('recovery_codes') as $code)
                        <li class="rounded bg-white/70 px-2 py-1 dark:bg-gray-900/60">{{ $code }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-6 space-y-6">
            <div class="flex items-start justify-between gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Autentikasi Dua Faktor</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Status:
                        @if ($enabled)
                            <span class="font-semibold text-emerald-600 dark:text-emerald-400">Aktif</span>
                        @else
                            <span class="font-semibold text-amber-600 dark:text-amber-400">Nonaktif</span>
                        @endif
                    </p>
                </div>

                @if (! $enabled && ! $pendingSecret)
                    <form method="POST" action="{{ route('admin.security.2fa.enable') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary-600">
                            Aktifkan 2FA
                        </button>
                    </form>
                @endif
            </div>

            @if ($pendingSecret)
                <div class="rounded-lg border border-amber-300 bg-amber-50 p-4 dark:border-amber-700 dark:bg-amber-950/40">
                    <p class="text-sm text-amber-900 dark:text-amber-200">
                        Tambahkan secret ini ke aplikasi authenticator (Google Authenticator, 1Password, Authy), lalu masukkan kode 6 digit.
                    </p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-amber-700 dark:text-amber-300">Secret</dt>
                            <dd class="mt-1 font-mono break-all text-amber-900 dark:text-amber-100">{{ $pendingSecret }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-amber-700 dark:text-amber-300">otpauth URI</dt>
                            <dd class="mt-1 font-mono break-all text-xs text-amber-900 dark:text-amber-100">{{ $otpauthUri }}</dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('admin.security.2fa.confirm') }}" class="mt-4 flex items-end gap-3">
                        @csrf
                        <div>
                            <label for="code" class="block text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-300">Kode 6 digit</label>
                            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6"
                                   class="mt-1 w-32 rounded-lg border border-amber-400 bg-white px-3 py-2 text-sm text-gray-900 dark:bg-gray-900 dark:text-white">
                            @error('code')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                            Konfirmasi
                        </button>
                    </form>
                </div>
            @endif

            @if ($enabled)
                <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Kode pemulihan</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Tersisa <span class="font-semibold">{{ $recoveryCodesRemaining }}</span> dari 8 kode.
                        Gunakan salah satunya jika perangkat authenticator hilang.
                    </p>

                    <form method="POST" action="{{ route('admin.security.recovery-codes.regenerate') }}" class="mt-3 flex items-end gap-3">
                        @csrf
                        <div>
                            <label for="recovery-password" class="block text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Konfirmasi password</label>
                            <input id="recovery-password" name="password" type="password" autocomplete="current-password"
                                   class="mt-1 w-64 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                            @error('password')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                            Buat kode baru
                        </button>
                    </form>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Membuat kode baru akan membatalkan semua kode lama.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.security.2fa.disable') }}" class="flex items-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                    @csrf
                    <div>
                        <label for="password" class="block text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Konfirmasi password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password"
                               class="mt-1 w-64 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:border-red-700 dark:text-red-400 dark:hover:bg-red-950">
                        Nonaktifkan 2FA
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-admin-layout>
