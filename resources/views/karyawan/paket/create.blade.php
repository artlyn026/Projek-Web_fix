<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Paket Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('paket.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="kode_paket" class="block text-gray-700 text-sm font-bold mb-2">Kode Resi / Paket:</label>
                            <input type="text" name="kode_paket" id="kode_paket" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: RESI-001" required>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_paket" class="block text-gray-700 text-sm font-bold mb-2">Jenis Paket:</label>
                            <select name="jenis_paket" id="jenis_paket" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="masuk">Paket Masuk (Ke Gudang)</option>
                                <option value="keluar">Paket Keluar (Dikirim ke Alamat)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="alamat_tujuan" class="block text-gray-700 text-sm font-bold mb-2">Alamat Tujuan / Keterangan:</label>
                            <textarea name="alamat_tujuan" id="alamat_tujuan" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan Paket
                            </button>
                            <a href="{{ route('paket.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>