<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Statistik Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <h3 class="text-lg font-bold text-gray-700 mb-2 px-2 border-l-4 border-blue-500">Statistik Hari Ini</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-blue-100 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500 flex items-center justify-between">
                    <div>
                        <div class="text-gray-600 font-semibold">Paket Masuk (Hari Ini)</div>
                        <div class="text-3xl font-bold text-blue-800">{{ $masuk_hari }}</div>
                    </div>
                    <div class="bg-blue-200 p-3 rounded-full text-blue-600">
                        📦 </div>
                </div>
                <div class="bg-orange-100 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-orange-500 flex items-center justify-between">
                    <div>
                        <div class="text-gray-600 font-semibold">Paket Keluar (Hari Ini)</div>
                        <div class="text-3xl font-bold text-orange-800">{{ $keluar_hari }}</div>
                    </div>
                    <div class="bg-orange-200 p-3 rounded-full text-orange-600">
                        🚚 </div>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-700 mb-2 px-2 border-l-4 border-green-500">Statistik Bulan Ini</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-green-100 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-green-800">{{ $masuk_bulan }}</div>
                    <div class="text-gray-600 font-semibold">Total Masuk Bulan Ini</div>
                </div>
                <div class="bg-red-100 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-red-800">{{ $keluar_bulan }}</div>
                    <div class="text-gray-600 font-semibold">Total Keluar Bulan Ini</div>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-700 mb-2 px-2 border-l-4 border-purple-500">Statistik Tahun Ini</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-purple-100 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-purple-800">{{ $masuk_tahun }}</div>
                    <div class="text-gray-600 font-semibold">Total Masuk Tahun Ini</div>
                </div>
                <div class="bg-yellow-100 overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <div class="text-4xl font-bold text-yellow-800">{{ $keluar_tahun }}</div>
                    <div class="text-gray-600 font-semibold">Total Keluar Tahun Ini</div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>