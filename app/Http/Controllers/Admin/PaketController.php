<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Perubahan;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index(Request $request){
    // Mulai Query
        $query = \App\Models\Paket::with('karyawan');

    // Filter Berdasarkan STATUS (Lebih Spesifik)
    if ($request->has('filter_status') && $request->filter_status != '') {
        $query->where('status', $request->filter_status);
    }
        

        // Ambil datanya (urutkan dari terbaru biar rapi)
        $data = $query->latest('tanggal_input')->get();

        return view('admin.paket.index', compact('data'));
    }

    public function edit(Paket $paket) {
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $r, \App\Models\Paket $paket){
        // 1. Ambil semua data input
        $data = $r->all();

        // 2. LOGIKA BARU (LEBIH PINTAR)
        // Cek dulu: Apakah Admin memilih status 'dibatalkan'?
        if ($r->status == 'dibatalkan') {
            // Jika Admin pilih batal, ya biarkan 'dibatalkan'. Jangan diubah otomatis.
            $data['status'] = 'dibatalkan';
        } 
        // Jika BUKAN dibatalkan, baru jalankan logika otomatis:
        else {
            if ($r->jenis_paket == 'masuk') {
                $data['status'] = 'proses';
            } elseif ($r->jenis_paket == 'keluar') {
                $data['status'] = 'selesai';
            }
        }

        // 3. Update ke Database
        $paket->update($data);

        // 4. Catat Log Perubahan
        \App\Models\Perubahan::create([
            'paket_id' => $paket->paket_id,
            'user_id' => auth()->id(),
            'aksi' => 'ubah',
            'waktu' => now(),
            'keterangan' => 'Update data paket (Status: ' . ucfirst($data['status']) . ')'
        ]);

        return redirect()->route('admin.paket.index');
    }

    public function destroy(Paket $paket) {
    // 1. Hapus dulu semua riwayat (log) yang berhubungan dengan paket ini
    $paket->perubahan()->delete();

    // 2. Baru hapus paketnya
    $paket->delete();

    // 3. Kembali ke halaman index
    return redirect()->route('admin.paket.index');
    }

    // Menampilkan Form Tambah
    public function create()
    {
        return view('admin.paket.create');
    }

    // Menyimpan Data Paket Baru
    public function store(Request $r){
        // LOGIKA OTOMATIS STATUS
        $status_otomatis = 'proses'; // Default
        if ($r->jenis_paket == 'keluar') {
            $status_otomatis = 'selesai';
        }

        $paket = \App\Models\Paket::create([
            'kode_paket'    => $r->kode_paket,
            'jenis_paket'   => $r->jenis_paket,
            'alamat_tujuan' => $r->alamat_tujuan,
            'tanggal_input' => now(),
            'status'        => $status_otomatis, // Pakai status otomatis
            'karyawan_id'   => auth()->id(),
            'admin_id'      => auth()->id(),
        ]);

        // ... (Kode Log Perubahan di bawahnya biarkan saja/sama seperti sebelumnya) ...
        \App\Models\Perubahan::create([
            'paket_id' => $paket->paket_id,
            'user_id' => auth()->id(),
            'aksi' => 'tambah',
            'waktu' => now(),
            'keterangan' => 'Admin input manual'
        ]);

        return redirect()->route('admin.paket.index');
    }
}

