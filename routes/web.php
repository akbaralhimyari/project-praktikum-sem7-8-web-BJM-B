<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JabatanController; 
Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['prefix' => 'admin','middleware' => ['auth']], function () {
    Route::resource('pengguna', UserController::class);
    Route::resource('jabatan', JabatanController::class);
Route::get('get-jabatan', [JabatanController::class, 
'getJabatan'])->name('get.jabatan');
Route::get('print-jabatan', [JabatanController::class, 'printPdf'])->name('print.jabatan');
Route::get('grafik-jabatan', [JabatanController::class, 'grafikJabatan'])->name('grafik.jabatan');
Route::get('get-grafik-jabatan', [JabatanController::class, 'getGrafik'])->name('get.grafik.jabatan');
Route::get('export-excel', [JabatanController::class, 'exportExcel'])->name('export.excel');
});