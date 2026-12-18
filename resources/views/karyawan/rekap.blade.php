<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Laporan Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="hidden print:block text-center mb-6">
                    <h1 class="text-2xl font-bold uppercase">Laporan Riwayat Paket</h1>
                    <p class="text-sm">Dicetak Oleh: {{ Auth::user()->nama_lengkap }}</p>
                    <p class="text-sm">Tanggal Cetak: {{ date('d F Y') }}</p>
                    <hr class="mt-4 border-2 border-black">
                </div>

                <div class="flex justify-between items-center mb-4 print:hidden">
                    <h3 class="text-lg font-bold text-gray-700">Data Riwayat Input Anda</h3>
                    <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Laporan (PDF)
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold">No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold">Tanggal Input</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold">Kode Paket</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold">Jenis</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold">Alamat Tujuan</th>
                                <th class="border border-gray-300 px-4 py-2 text-left text-sm font-semibold">Status Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $key => $p)
                            <tr class="hover:bg-gray-50">
                                <td class="border border-gray-300 px-4 py-2 text-center">{{ $key + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ \Carbon\Carbon::parse($p->tanggal_input)->format('d/m/Y H:i') }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2 font-bold">{{ $p->kode_paket }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ ucfirst($p->jenis_paket) }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">{{ $p->alamat_tujuan }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <span class="px-2 py-1 rounded text-xs font-bold border 
                                        {{ $p->status == 'proses' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : '' }}
                                        {{ $p->status == 'selesai' ? 'bg-green-100 text-green-800 border-green-200' : '' }}
                                        {{ $p->status == 'dibatalkan' ? 'bg-red-100 text-red-800 border-red-200' : '' }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="border border-gray-300 px-4 py-6 text-center text-gray-500">
                                    Belum ada data riwayat paket.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="hidden print:block mt-20">
                    <div class="flex justify-end">
                        <div class="text-center">
                            <p class="mb-20">Semarang, {{ date('d F Y') }}</p>
                            <p class="font-bold underline">{{ Auth::user()->nama_lengkap }}</p>
                            <p>Staff Operasional</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        @media print {
            /* Sembunyikan Sidebar, Header, dan Footer Website saat print */
            nav, aside, header, footer, .print\:hidden {
                display: none !important;
            }
            /* Atur margin halaman kertas */
            @page {
                margin: 2cm;
            }
            /* Pastikan background warna tabel tercetak */
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            /* Lebarkan konten tabel agar memenuhi kertas */
            .max-w-7xl {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .py-12 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }
        }
    </style>
</x-app-layout>