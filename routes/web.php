<?php

use App\Http\Controllers\MyprojectController;
use App\Http\Middleware\NoCache;
use Illuminate\Support\Facades\Route;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;

Route::middleware(['auth', NoCache::class])->group(function(){
    Route::get('/',[MyprojectController::class,'index']);
    Route::get('/data_user',[MyprojectController::class,'user']);
    Route::get('/data_alat',[MyprojectController::class,'alat']);
    Route::get('/alat',[MyprojectController::class,'cari_alat']);
    Route::get('/data_peminjaman',[MyprojectController::class,'peminjaman']);
    Route::get('/permintaan',[MyprojectController::class,'permintaan']);
    Route::get('/pengaturan',[MyprojectController::class,'pengaturan']);
    Route::get('/riwayat',[MyprojectController::class,'riwayat']);
    Route::get('/informasi_peminjaman',[MyprojectController::class,'informasi_peminjaman']);
    //proses logout
    Route::get('/logout',[MyprojectController::class,'logout']);
    //proses tambah barang
    Route::post('/proses_tambah_alat',[MyprojectController::class,'proses_tambah_barang']);
    //proses tambah user
    Route::post('/proses_tambah_user',[MyprojectController::class,'proses_tambah_user']);
    //proses ajukan peminjaman
    Route::post('/proses_permintaan',[MyprojectController::class,'proses_permintaan']);
    Route::get('proses_peminjaman/{id}',[MyprojectController::class,'proses_setujui_peminjaman']);
    // Route::post('proses_peminjaman/',[MyprojectController::class,'proses_peminjaman']);
    Route::get('proses_hapus_barang/{id}',[MyprojectController::class,'proses_hapus_barang']);
    Route::post('/proses_edit/{id}',[MyprojectController::class,'proses_edit_barang']);
    Route::get('/proses_tolak_peminjaman/{id}',[MyprojectController::class,'proses_tolak_peminjaman']);
    Route::get('hapus_data_peminjaman/{id}',[MyprojectController::class,'hapus_data_peminjaman']);
    Route::post('/update_info',[MyprojectController::class,'update_info']);
    Route::post('hapus_data_peminjaman/{id}',[MyprojectController::class,'hapus_data_permintaan_peminjaman']);
    Route::post('proses_kembalikan_barang/{id}',[MyprojectController::class,'proses_kembalikan_barang']);
    Route::post('/proses_pengembalian', [MyprojectController::class, 'proses_pengembalian']);
    Route::post('/scan', [MyprojectController::class, 'scan']);
    Route::get('/barcode/download/{id}', [MyprojectController::class, 'downloadBarcode'])
    ->name('barcode.download');
    Route::post('/scan-barcode', [MyprojectController::class, 'scanBarcode']);
    Route::post('/proses_konfirmasi', [MyprojectController::class, 'proses_konfirmasi']);
    Route::get('/riwayat_activity',[MyprojectController::class,'activity']);
});
Route::get('/auth',[MyprojectController::class,'auth'])->name('login');

//proses login
Route::post('/proses_login',[MyprojectController::class,'proses_login']);
//proses register
Route::post('/proses_register',[MyprojectController::class,'proses_register']);
