<x-auth-layout>
    <x-slot:title>Verifikasi Dua Faktor</x-slot:title>

    <div class="space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-bold text-gray-900">Verifikasi Dua Faktor</h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Masukkan kode 6 digit dari aplikasi authenticator Anda, atau salah satu kode pemulihan.
            </p>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="{{ route('admin.two-factor.verify') }}">
            @csrf

            <div>
                <label for="code" class="sr-only">Kode autentikasi</label>
                <input
                    id="code"
                    name="code"
                    type="text"
                    autocomplete="one-time-code"
                    maxlength="11"
                    required
                    autofocus
                    class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    placeholder="123456 atau ABCDE-FGHIJ"
                />
                @error('code')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Verifikasi
            </button>

            <p class="text-center text-sm text-gray-500">
                <a href="{{ route('admin.login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Kembali ke login</a>
            </p>
        </form>
    </div>
</x-auth-layout>
