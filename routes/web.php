<?php

use App\Http\Controllers\KeranjangBelanjaDBController;
use App\Http\Controllers\NilaiKuliahDBController;
use App\Http\Controllers\PraEASDBController;
use App\Http\Controllers\ProdukDBController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PegawaiController;
//use App\Http\Controllers\BlogController;
use App\Http\Controllers\PegawaiDBController;
use App\Http\Controllers\NilaiPesertaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('halo', function () {
    return "<h1>Halo, Selamat datang</h1> di tutorial laravel <i>www.malasngoding.com</i>";
});

Route::get('blog', function () {
    return view('blog');
});

Route::get('pert1', function () {
    return view('pertemuan1');
});

Route::get('pert2', function () {
    return view('pertemuan2');
});

Route::get('pert3', function () {
    return view('pertemuan3');
});

Route::get('pert4', function () {
    return view('pertemuan4');
});

Route::get('pert5', function () {
    return view('pertemuan5');
});


Route::get('dosen', [DosenController::class, 'index']);
Route::get('biodata', [DosenController::class, 'biodata']);


Route::get('/pegawainama/{nama}', [PegawaiController::class, 'index']);
Route::get('/formulir', [PegawaiController::class, 'formulir']);
Route::post('/formulir/proses', [PegawaiController::class, 'proses']);

//blog
// Route::get('/blog', [BlogController::class, 'home']);
// Route::get('/blog/tentang', [BlogController::class, 'tentang']);
// Route::get('/blog/kontak', [BlogController::class, 'kontak']);

//crud tabel pegawai
Route::get('/pegawai', [PegawaiDBController::class, 'index']);
Route::get('/pegawaitambah', [PegawaiDBController::class, 'tambah']);
Route::post('/pegawaistore', [PegawaiDBController::class, 'store']);
Route::get('/pegawaiedit/{id}', [PegawaiDBController::class, 'edit']);
Route::post('/pegawaiupdate', [PegawaiDBController::class, 'update']);
Route::get('/pegawaihapus/{id}', [PegawaiDBController::class, 'hapus']);
Route::get('/pegawaicari', [PegawaiDBController::class, 'cari']);

//crud tabel nilaikuliah
Route::get('/nilaikuliah', [NilaiKuliahDBController::class, 'index']);
Route::get('/datatambah', [NilaiKuliahDBController::class, 'tambah']);
Route::post('/nkstore', [NilaiKuliahDBController::class, 'store']);

//crud tabel keranjangbelanja
//{id} dipakai untuk menentukan record mana yang dipilih -> ambil data dari database -> tampilkan data lama -> user mengedit -> update database
//route {id} sering dipakai utk /edit/{id}, /hapus/{id}, /detail/{id}, /show/{id} karena perlu tau id record yg dituju
Route::get('/keranjangbelanja', [KeranjangBelanjaDBController::class, 'index']);
Route::get('/kbtambah', [KeranjangBelanjaDBController::class, 'tambah']);
Route::post('/kbstore', [KeranjangBelanjaDBController::class, 'store']);
Route::get('/kbhapus/{id}', [KeranjangBelanjaDBController::class, 'hapus']);

//crud tabel bedak (tugas pra eas)
Route::get('/praeas', [PraEASDBController::class, 'index']);
Route::get('/bedaktambah', [PraEASDBController::class, 'tambah']);
Route::post('/bedakstore', [PraEASDBController::class, 'store']);
Route::get('/bedakedit/{id}', [PraEASDBController::class, 'edit']);
Route::post('/bedak/update', [PraEASDBController::class, 'update']);
Route::get('/bedakhapus/{id}', [PraEASDBController::class, 'hapus']);
Route::get('/bedakcari', [PraEASDBController::class, 'cari']);

//route CRUD siswa
// GET/siswa menampilkan semua data, GET /siswa/create menampilkan form, POST/siswa menyimpan data, GET /siswa/{nrp}/edit menampilkan data lama, PUT /siswa/{nrp} mengubah data, DELETE /siswa/{nrp} menghapus data
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{nrp}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{nrp}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{nrp}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

//crud tabel produk
Route::get('/produk', [ProdukDBController::class, 'index']);
Route::get('/ptambah', [ProdukDBController::class, 'tambah']);
Route::post('/pstore', [ProdukDBController::class, 'store']);
Route::get('/pedit/{id}', [ProdukDBController::class, 'edit']);
Route::post('/pupdate', [ProdukDBController::class, 'update']);
Route::get('/phapus/{id}', [ProdukDBController::class, 'hapus']);
Route::get('/pcari', [ProdukDBController::class, 'cari']);

//crud tabel pegawai
Route::get('/eas', [NilaiPesertaController::class, 'index']);
Route::get('/nilaipesertatambah', [NilaiPesertaController::class, 'tambah']);
Route::post('/nilaipesertastore', [NilaiPesertaController::class, 'store']);