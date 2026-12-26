<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::get('/menu/jatiwaringin', fn() => view('menu.jatiwaringin'))->name('menu.jatiwaringin');
    Route::get('/menu/umbulharjo', fn() => view('menu.umbulharjo'))->name('menu.umbulharjo');

    Route::get('/keuangan/jatiwaringin', fn() => view('keuangan.jatiwaringin'))->name('keuangan.jatiwaringin');
    Route::get('/keuangan/umbulharjo', fn() => view('keuangan.umbulharjo'))->name('keuangan.umbulharjo');

    Route::get('/laporan/jatiwaringin', fn() => view('laporan.jatiwaringin'))->name('laporan.jatiwaringin');
    Route::get('/laporan/umbulharjo', fn() => view('laporan.umbulharjo'))->name('laporan.umbulharjo');
    Route::get('/laporan/gabungan', fn() => view('laporan.gabungan'))->name('laporan.gabungan');
    Route::get('/target', fn() => view('target.index'))->name('target.index');
    Route::get('/users', fn() => view('user.index'))->name('user.index');

    Route::get('/laporan/export/pdf/{cabang}/{tahun}/{bulan?}', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('/laporan/export/excel/{cabang}/{tahun}/{bulan?}', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
    Route::get('/laporan/gabungan/export/pdf/{tahun}/{bulan?}', [LaporanController::class, 'exportGabunganPdf'])->name('laporan.gabungan.export.pdf');
    Route::get('/laporan/gabungan/export/excel/{tahun}/{bulan?}', [LaporanController::class, 'exportGabunganExcel'])->name('laporan.gabungan.export.excel');
});

require __DIR__.'/auth.php';