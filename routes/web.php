<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PaketController as AdminPaketController;
use App\Http\Controllers\Karyawan\PaketController as KaryawanPaketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Models\Paket;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // 1. Ambil Statistik Utama (Sesuai Mockup)
    $total_masuk   = \App\Models\Paket::where('jenis_paket', 'masuk')->count();
    $total_keluar  = \App\Models\Paket::where('jenis_paket', 'keluar')->count();
    
    // Tambahan Data Baru (Sesuai Mockup)
    $belum_dikirim = \App\Models\Paket::where('status', 'proses')->count(); 
    $sudah_selesai = \App\Models\Paket::where('status', 'selesai')->count();

    // 2. Ambil 5 Paket Terakhir (Untuk Tabel)
    $recent_activities = \App\Models\Paket::with('karyawan')
                            ->latest('tanggal_input')
                            ->take(5)
                            ->get();

    return view('dashboard', compact(
        'total_masuk', 
        'total_keluar', 
        'belum_dikirim', 
        'sudah_selesai', 
        'recent_activities'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-profile', [ProfileController::class, 'show'])->name('profile.show');
});

Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class,'index']);
    Route::resource('/admin/user', AdminUserController::class);
    Route::resource('/admin/paket', AdminPaketController::class)->names('admin.paket');
});

Route::middleware(['auth','karyawan'])->group(function () {
    Route::resource('/karyawan/paket', KaryawanPaketController::class);
    Route::get('/karyawan/rekap', [KaryawanPaketController::class,'rekap']);
});

require __DIR__.'/auth.php';
