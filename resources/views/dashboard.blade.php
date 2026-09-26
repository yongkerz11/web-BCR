<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-semibold text-gray-900">Dashboard</h1>
    </x-slot>

    {{-- Welcome --}}
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <p class="text-gray-900 font-medium">Selamat datang, {{ Auth::user()->name }}.</p>
        <p class="mt-1 text-sm text-gray-500">
            Kamu login sebagai <span class="font-medium text-gray-700">{{ Auth::user()->role->label() }}</span>.
        </p>
    </div>

    {{-- Placeholder stats --}}
    <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach(['Total Shipments', 'In Transit', 'Delivered', 'Returned'] as $label)
        <div class="rounded-lg border border-gray-200 bg-white p-4">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold text-gray-300">—</p>
        </div>
        @endforeach
    </div>
</x-app-layout>
