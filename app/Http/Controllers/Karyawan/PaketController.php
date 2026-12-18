<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Perubahan;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index() {
        $paket = Paket::where('karyawan_id', auth()->id())->get();
        return view('karyawan.paket.index', compact('paket'));
    }

    public function create() {
        return view('karyawan.paket.create');
    }

    // MENAMPILKAN FORM EDIT
    public function edit($id)
    {
        // Pastikan karyawan hanya bisa edit paket miliknya sendiri
        $paket = \App\Models\Paket::where('paket_id', $id)
                    ->where('karyawan_id', auth()->id())
                    ->firstOrFail();

        return view('karyawan.paket.edit', compact('paket'));
    }

    // MENYIMPAN PERUBAHAN
    public function update(Request $r, $id)
    {
        $paket = \App\Models\Paket::where('paket_id', $id)
                    ->where('karyawan_id', auth()->id())
                    ->firstOrFail();

        // LOGIKA OTOMATIS STATUS (Sesuai Jenis Paket)
        $status_baru = $paket->status; // Default status lama
        
        if ($r->jenis_paket == 'masuk') {
            $status_baru = 'proses';
        } elseif ($r->jenis_paket == 'keluar') {
            $status_baru = 'selesai';
        }

        // Update Data
        $paket->update([
            'jenis_paket'   => $r->jenis_paket,
            'alamat_tujuan' => $r->alamat_tujuan,
            'status'        => $status_baru, // Status berubah otomatis
        ]);

        // Catat di Log Perubahan
        \App\Models\Perubahan::create([
            'paket_id' => $paket->paket_id,
            'user_id' => auth()->id(),
            'aksi' => 'ubah',
            'waktu' => now(),
            'keterangan' => 'Karyawan merevisi data paket'
        ]);

        return redirect()->route('paket.index');
    }

    public function store(Request $r) {
        $p = Paket::create([
            'kode_paket'=>$r->kode_paket,
            'jenis_paket'=>$r->jenis_paket,
            'tanggal_input'=>now(),
            'alamat_tujuan'=>$r->alamat_tujuan,
            'status'=>'proses',
            'karyawan_id'=>auth()->user()->user_id,
        ]);

        Perubahan::create([
            'paket_id'=>$p->paket_id,
            'user_id'=>auth()->id(),
            'aksi'=>'tambah',
            'waktu'=>now()
        ]);

        return redirect()->route('paket.index');
    }

    public function rekap() {
        $data = Paket::where('karyawan_id', auth()->id())->get();
        return view('karyawan.rekap', compact('data'));
    }
}

