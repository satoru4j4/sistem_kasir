<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Barang;
use App\Models\Belanja;
use App\Models\User;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Exports\BarangExport;
use Maatwebsite\Excel\Facades\Excel;

Route::group(["middleware"=>"auth"],function(){

Route::get('/backup-database', [DashboardController::class, 'backupDatabase'])->name('backup.database');

Route::get('/',[DashboardController::class,'index']);

Route::get('/barang/export', function (Request $request) {
    return Excel::download(new BarangExport($request->search), 'data_barang.xlsx');
})->name('barang.export');

Route::get('/barang',[BarangController::class,'index']);
Route::resource('/barang',BarangController::class);


Route::get('/belanja',[BelanjaController::class,'index']);
Route::get('/belanja/export-pdf', [BelanjaController::class, 'exportPdf'])->name('belanja.exportPdf');
Route::resource('/belanja',BelanjaController::class);
Route::post('/cari_barang',[BelanjaController::class,'cari']);

Route::get('/petugas',[KaryawanController::class,'index']);
Route::resource('/petugas',KaryawanController::class);

Route::get('/detail_transaksi/{nota}/export', [TransaksiController::class, 'exportPdf'])->name('transaksi.exportPdf');

Route::get('/detail_transaksi/{nota}',[TransaksiController::class,'lihat']);
Route::get('/menu_transaksi',[TransaksiController::class,'menu_transaksi']);
Route::get('/transaksi',[TransaksiController::class,'index']);

Route::get('/transaksi/export-pdf', [TransaksiController::class, 'exportPdfAll'])->name('transaksi.exportPdfAll');

Route::resource('/transaksi',TransaksiController::class);

});

Route::get('/login',[KaryawanController::class,'login'])->name('login');
Route::post('/proseslogin',[KaryawanController::class,'proseslogin']);
Route::get('/logout',[KaryawanController::class,'logout']);
