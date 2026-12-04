<div class="min-h-screen bg-gray-50">
    @if(auth()->check())
        <div class="bg-white shadow-sm border-b border-gray-200">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-b border-gray-200">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-gray-900 hover:text-gray-700">
                            Quananta Admin
                        </a>
                    </div>
                    <div class="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
                        <a href="{{ route('admin.dashboard') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            Dashboard
                        </a>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:ms-auto">
                        @if(auth()->user())
                            <div class="ms-3 relative">
                                <div class="flex items-center">
                                    <span class="hidden ms-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
                                    </span>
                                    <span class="font-medium text-gray-700">
                                        {{ auth()->user()->name }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </nav>
        </div>
    @endif

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>
</div>