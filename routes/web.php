<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\jurusancontroller;
use App\Http\Controllers\kelascontroller;
use App\Http\Controllers\siswacontroller;
use App\Http\Controllers\sppcontroller;
use App\Http\Controllers\pembayaransppcontroller;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\DiscountSiswacontroller;
use App\Http\Controllers\ppdbcontroller;
use App\Http\Controllers\pembayaranppdbcontroller;


Route::get('/', function () {
    return view('login');
});

Route::get('/login', [logincontroller::class, 'showLoginForm'])->name('login');
Route::post('/loginproses', [logincontroller::class, 'login'])->name('login.process');
Route::post('/logout', [logincontroller::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    route::get('/dashboard', [dashboardcontroller::class, 'index'])->name('dashboard');

    route::get('/user', [usercontroller::class, 'index'])->name('user');
    Route::get('/user/tambah', [usercontroller::class, 'create'])->name('users.create');
    route::post('/user/simpan', [usercontroller::class, 'store'])->name('user.store');
    route::get('/user/{id}/edit', [usercontroller::class, 'edit'])->name('user.edit');
    route::put('/user/{id}/update', [usercontroller::class, 'update'])->name('user.update');
    route::delete('/user/{id}/delete', [usercontroller::class, 'destroy'])->name('users.destroy');

    route::get('/jurusan', [jurusancontroller::class, 'index'])->name('jurusan');
    route::get('/jurusan/tambah', [jurusancontroller::class, 'create'])->name('jurusan.create');
    route::post('/jurusan/store', [jurusancontroller::class, 'store'])->name('jurusan.store');
    route::get('/jurusan/{id}/edit', [jurusancontroller::class, 'edit'])->name('jurusan.edit');
    route::put('/jurusan/{id}/update', [jurusancontroller::class, 'update'])->name('jurusan.update');

    route::get('/kelas', [kelascontroller::class, 'index'])->name('kelas');
    route::get('/kelas/tambah', [kelascontroller::class, 'create'])->name('kelas.create');
    route::post('/kelas/simpan', [kelascontroller::class, 'store'])->name('kelas.store');
    route::get('/kelas/{id}/edit', [kelascontroller::class, 'edit'])->name('kelas.edit');
    route::put('/kelas/{id}/update', [kelascontroller::class, 'update'])->name('kelas.update');
    route::delete('/kelas/{id}/delete', [kelascontroller::class, 'destroy'])->name('kelas.destroy');

    route::get('/siswa', [siswacontroller::class, 'index'])->name('siswa');
    route::get('/siswa/tambah', [siswacontroller::class, 'create'])->name('siswa.create');
    route::post('/siswa/simpan', [siswacontroller::class, 'store'])->name('siswa.store');
    route::get('/siswa/{id}/edit', [siswacontroller::class, 'edit'])->name('siswa.edit');
    route::put('/siswa/{id}/update', [siswacontroller::class, 'update'])->name('siswa.update');
    route::delete('/siswa/{id}/delete', [siswacontroller::class, 'destroy'])->name('siswa.destroy');

    route::get('/spp', [sppcontroller::class, 'index'])->name('spp');
    route::get('/spp/tambah', [sppcontroller::class, 'create'])->name('spp.create');
    route::post('/spp/simpan', [sppcontroller::class, 'store'])->name('spp.store');
    route::get('/spp/{id}/edit', [sppcontroller::class, 'edit'])->name('spp.edit');
    route::put('/spp/{id}/update', [sppcontroller::class, 'update'])->name('spp.update');
    route::delete('/spp/{id}/delete', [sppcontroller::class, 'destroy'])->name('spp.destroy');

    route::get('/pembayaranspp', [pembayaransppcontroller::class, 'index'])->name('pembayaranspp');
    route::get('/pembayaranspp/tambah', [pembayaransppcontroller::class, 'create'])->name('pembayaranspp.create');
    route::post('/pembayaranspp/simpan', [pembayaransppcontroller::class, 'store'])->name('pembayaranspp.store');
    route::get('/pembayaranspp/{id}/edit', [pembayaransppcontroller::class, 'edit'])->name('pembayaranspp.edit');
    route::put('/pembayaranspp/{id}/update', [pembayaransppcontroller::class, 'update'])->name('pembayaranspp.update');
    Route::get('/pembayaranspp/{id}/cetak', [PembayaranSppController::class, 'cetakStruk'])->name('pembayaranspp.cetak');

    route::get('/discountsiswa', [DiscountSiswacontroller::class, 'index'])->name('discountsiswa');
    route::get('/discountsiswa/tambah', [DiscountSiswacontroller::class, 'create'])->name('discount_siswa.create');
    route::post('/discountsiswa/simpan', [DiscountSiswacontroller::class, 'store'])->name('discount_siswa.store');
    route::get('/discountsiswa/{id}/edit', [DiscountSiswacontroller::class, 'edit'])->name('discount_siswa.edit');
    route::put('/discountsiswa{id}/update', [DiscountSiswacontroller::class, 'update'])->name('discount_siswa.update');
    route::delete('/discountsiswa{id}/delete', [DiscountSiswacontroller::class, 'destroy'])->name('discount_siswa.destroy');

    route::get('/ppdb', [ppdbcontroller::class, 'index'])->name('ppdb');
    route::get('/ppdb/tambah', [ppdbcontroller::class, 'create'])->name('ppdb.tambah');
    route::post('/ppdb/simpan', [ppdbcontroller::class, 'store'])->name('ppdb.store');
    route::get('/ppdb/{id}/edit', [ppdbcontroller::class, 'edit'])->name('ppdb.edit');
    route::put('/ppdb/{id}/update', [ppdbcontroller::class, 'update'])->name('ppdb.update');
    route::delete('/ppdb/{id}/delete', [ppdbcontroller::class, 'destroy'])->name('ppdb.destroy');

    route::get('/pembayaranppdb', [pembayaranppdbcontroller::class, 'index'])->name('pembayaranppdb');
    route::get('/pembayaranppdb/tambah', [pembayaranppdbcontroller::class, 'create'])->name('pembayaranppdb.create');
    route::post('/pembayaranppdb/simpan', [pembayaranppdbcontroller::class, 'store'])->name('pembayaranppdb.store');
    route::get('/pembayaranppdb/{id}/edit', [pembayaranppdbcontroller::class, 'edit'])->name('pembayaranppdb.edit');
    route::put('/pembayaranppdb/{id}/update', [pembayaranppdbcontroller::class, 'update'])->name('pembayaranppdb.update');
    route::get('pembayaranppdb{id}/cetak', [pembayaranppdbcontroller::class, 'cetak'])->name('pembayaranppdb.cetak');
    route::get('/logout', [logincontroller::class, 'logout'])->name('logout');
});
