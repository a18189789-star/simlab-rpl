<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute khusus role Laboran
    Route::middleware(['role:laboran'])->group(function () {
        Route::resource('/barang', BarangController::class);

        // Rute lanjutan Laboran sesuai LKPD (aktifkan saat controller-nya sudah dibuat):
        // Route::get('/admin/peminjaman', [AdminPeminjamanController::class, 'index'])->name('admin.peminjaman.index');
        // Route::patch('/admin/peminjaman/{id}/approve', [AdminPeminjamanController::class, 'approve'])->name('admin.peminjaman.approve');
        // Route::patch('/admin/peminjaman/{id}/reject', [AdminPeminjamanController::class, 'reject'])->name('admin.peminjaman.reject');
        // Route::patch('/admin/peminjaman/{id}/return', [AdminPeminjamanController::class, 'returnItem'])->name('admin.peminjaman.return');
        // Route::get('/admin/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('admin.laporan.pdf');
    });

    // Rute khusus role Siswa (aktifkan saat controller-nya sudah dibuat):
    Route::middleware(['role:siswa'])->group(function () {
        // Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
        // Route::post('/peminjaman', [SiswaPeminjamanController::class, 'store'])->name('peminjaman.store');
        // Route::get('/riwayat-pinjam', [SiswaPeminjamanController::class, 'index'])->name('riwayat-pinjam.index');
    });
});

require __DIR__.'/auth.php';