<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Paket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                        
                        <a href="{{ route('admin.paket.create') }}" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded shadow">
                            + Input Paket Manual
                        </a>

                        <form method="GET" action="{{ route('admin.paket.index') }}" class="flex items-center gap-2">
                            <label class="text-sm font-bold text-gray-700">Filter Status:</label>
                            
                            <select name="filter_status" onchange="this.form.submit()" class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm text-sm">
                                <option value="">-- Semua Status --</option>
                                
                                <option value="proses" {{ request('filter_status') == 'proses' ? 'selected' : '' }}>🟡 Proses (Gudang)</option>
                                <option value="selesai" {{ request('filter_status') == 'selesai' ? 'selected' : '' }}>🟢 Selesai (Terkirim)</option>
                                <option value="dibatalkan" {{ request('filter_status') == 'dibatalkan' ? 'selected' : '' }}>🔴 Dibatalkan</option>
                            </select>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Input</th> <th class="border border-gray-300 px-4 py-2 text-left">Kode Paket</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Jenis</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Alamat Tujuan</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Karyawan Input</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $key => $p)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">{{ $key + 1 }}</td>
                                    
                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($p->tanggal_input)->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="border border-gray-300 px-4 py-2 font-bold">{{ $p->kode_paket }}</td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="{{ $p->jenis_paket == 'masuk' ? 'text-green-600' : 'text-blue-600' }} font-bold">
                                            {{ ucfirst($p->jenis_paket) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $p->alamat_tujuan }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $p->karyawan->nama_lengkap ?? 'User Terhapus' }}</td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="px-2 py-1 rounded text-white text-xs font-bold
                                            {{ $p->status == 'proses' ? 'bg-yellow-500' : '' }}
                                            {{ $p->status == 'selesai' ? 'bg-green-500' : '' }}
                                            {{ $p->status == 'dibatalkan' ? 'bg-red-500' : '' }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <a href="{{ route('admin.paket.edit', $p->paket_id) }}" class="text-yellow-600 hover:text-yellow-900 font-bold mr-2 text-sm">Update</a>
                                        <form action="{{ route('admin.paket.destroy', $p->paket_id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus paket ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="border border-gray-300 px-4 py-6 text-center text-gray-500">
                                        Tidak ada data paket ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>