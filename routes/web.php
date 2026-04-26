<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('halo', function () {
	return "<h1>Halo, Selamat datang</h1> di tutorial laravel <i>www.malasngoding.com</i>";
});

Route::get('blog', function () {
	return view('blog');
});

Route::get('pert5', function () {
	return view('pertemuan5');
});

Route::get('dosen', [DosenController::class, 'index']);
Route::get('biodata', [DosenController::class, 'biodata']);

Route::get('pert1', function () {
	return view('pertemuan1');
});

Route::get('pert2', fn() => view('pertemuan2'));
Route::get('pert2-css', fn() => view('pertemuan2_css'));

Route::get('pert3', fn() => view('pertemuan3'));

Route::get('pert4', fn() => view('pertemuan4'));