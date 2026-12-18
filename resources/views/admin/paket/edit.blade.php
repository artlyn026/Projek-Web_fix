<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Paket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('admin.paket.update', $paket->paket_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kode Paket:</label>
                            <input type="text" value="{{ $paket->kode_paket }}" class="bg-gray-200 shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none" readonly>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_paket" class="block text-gray-700 text-sm font-bold mb-2">Jenis Paket:</label>
                            <select name="jenis_paket" id="jenis_paket" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="masuk" {{ $paket->jenis_paket == 'masuk' ? 'selected' : '' }}>Paket Masuk</option>
                                <option value="keluar" {{ $paket->jenis_paket == 'keluar' ? 'selected' : '' }}>Paket Keluar</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">*Ubah ini jika karyawan salah input jenis paket.</p>
                        </div>

                        <div class="mb-4">
                            <label for="alamat_tujuan" class="block text-gray-700 text-sm font-bold mb-2">Alamat Tujuan:</label>
                            <textarea name="alamat_tujuan" id="alamat_tujuan" rows="2" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('alamat_tujuan', $paket->alamat_tujuan) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Update Status:</label>
                            <select name="status" id="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="proses" {{ $paket->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $paket->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $paket->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.paket.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>