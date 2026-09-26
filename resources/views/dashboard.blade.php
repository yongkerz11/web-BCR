<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-2">
                        Selamat datang, {{ Auth::user()->name }}!
                    </h3>
                    <p class="text-gray-600">
                        Role kamu: <span class="font-medium">{{ Auth::user()->role->label() }}</span>
                    </p>
                </div>
            </div>

            <!-- Placeholder Cards -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Total Shipments</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-400">—</div>
                    <div class="mt-1 text-xs text-gray-400">Coming soon</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">In Transit</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-400">—</div>
                    <div class="mt-1 text-xs text-gray-400">Coming soon</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Delivered</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-400">—</div>
                    <div class="mt-1 text-xs text-gray-400">Coming soon</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Returned</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-400">—</div>
                    <div class="mt-1 text-xs text-gray-400">Coming soon</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
