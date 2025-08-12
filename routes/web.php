<?php

use App\Http\Controllers\DaftarController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\DosenController;
use App\Http\Controllers\LaporanDaftarController;
use App\Http\Controllers\LaporanPasienController;
use \App\Http\Controllers\PasienController;
use \Illuminate\Auth\Middleware\Authenticate;
use \App\Http\Controllers\MahasiswaController;
use \App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\PoliController;

Route::middleware([Authenticate::class])->group(function () { 
    Route::resource('pasien', PasienController::class); 
    Route::resource('daftar', DaftarController::class); 
    Route::resource('poli', PoliController::class);
    Route::resource('laporan-pasien', LaporanPasienController::class);
    Route::resource('laporan-daftar', LaporanDaftarController::class); 
    });

 Route::get('logout',function (){
    Auth::logout();
    return redirect('login');
 });

route::resource('pasien', PasienController::class)->middleware(Authenticate::class);
Route::resource('matakuliah', MatakuliahController::class);
Route::get('mahasiswa',[MahasiswaController::class,'index']);
Route::get('mahasiswa/create',[MahasiswaController::class,'create']);
Route::get('mahasiswa/tambah',[MahasiswaController::class,'tambah']);

Route::get('dosen',[DosenController::class,'index']);
Route::get('dosen/tambah',[DosenController::class,'tambah']);




Route::get('profil',function(){
    return '<h1>hello world</h1>';
} );

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
