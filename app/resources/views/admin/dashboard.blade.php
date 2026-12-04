<x-app-layout>
    <x-slot:title>Dashboard Admin</x-slot:title>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                            <p class="mt-1 text-sm text-gray-600">
                                Selamat datang, {{ auth()->user()->name }}!
                            </p>
                        </div>
                        <div>
                            <a
                                href="{{ route('admin.logout') }}"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                                </svg>
                                Keluar
                            </a>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-sm font-medium text-gray-500">Total Pengguna</h3>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">12</p>
                            </div>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-sm font-medium text-gray-500">Layanan Aktif</h3>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">8</p>
                            </div>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-sm font-medium text-gray-500">Studi Kasus</h3>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">5</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>