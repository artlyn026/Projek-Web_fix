<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket; // Panggil Model Paket
use Carbon\Carbon;    // Panggil Library Waktu (PENTING)

class DashboardController extends Controller
{
    public function index()
    {
        // Siapkan referensi waktu saat ini
        $today = Carbon::today();
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;

        // 1. Hitung Statistik HARI INI
        $masuk_hari  = Paket::where('jenis_paket', 'masuk')->whereDate('tanggal_input', $today)->count();
        $keluar_hari = Paket::where('jenis_paket', 'keluar')->whereDate('tanggal_input', $today)->count();

        // 2. Hitung Statistik BULAN INI
        $masuk_bulan  = Paket::where('jenis_paket', 'masuk')->whereMonth('tanggal_input', $month)->count();
        $keluar_bulan = Paket::where('jenis_paket', 'keluar')->whereMonth('tanggal_input', $month)->count();

        // 3. Hitung Statistik TAHUN INI
        $masuk_tahun  = Paket::where('jenis_paket', 'masuk')->whereYear('tanggal_input', $year)->count();
        $keluar_tahun = Paket::where('jenis_paket', 'keluar')->whereYear('tanggal_input', $year)->count();

        // Kirim semua variabel ke View
        return view('admin.dashboard', compact(
            'masuk_hari', 'keluar_hari',
            'masuk_bulan', 'keluar_bulan',
            'masuk_tahun', 'keluar_tahun'
        ));
    }
}