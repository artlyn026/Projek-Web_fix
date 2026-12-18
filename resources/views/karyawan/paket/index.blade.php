<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Input Paket Anda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <a href="{{ route('paket.create') }}" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                        + Input Paket Baru
                    </a>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Kode Paket</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Jenis</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Alamat Tujuan</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Input</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Status Terkini</th>
                                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th> </tr>
                            </thead>
                            <tbody>
                                @forelse($paket as $key => $p)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-2">{{ $key + 1 }}</td>
                                    <td class="border border-gray-300 px-4 py-2 font-bold">{{ $p->kode_paket }}</td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="{{ $p->jenis_paket == 'masuk' ? 'text-green-600' : 'text-blue-600' }} font-bold">
                                            {{ ucfirst($p->jenis_paket) }}
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $p->alamat_tujuan }}</td>
                                    <td class="border border-gray-300 px-4 py-2">{{ $p->tanggal_input }}</td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="px-2 py-1 rounded text-white text-xs font-bold
                                            {{ $p->status == 'proses' ? 'bg-yellow-500' : '' }}
                                            {{ $p->status == 'selesai' ? 'bg-green-500' : '' }}
                                            {{ $p->status == 'dibatalkan' ? 'bg-red-500' : '' }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <a href="{{ route('paket.edit', $p->paket_id) }}" class="text-blue-600 hover:text-blue-900 font-bold underline">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-6 text-center text-gray-500">
                                        Anda belum pernah menginput paket apapun.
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