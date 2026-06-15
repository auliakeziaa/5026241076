<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiPesertaController extends Controller
{
	public function index()
	{
    	// mengambil data dari table pegawai
		$nilaipeserta = DB::table('nilai_peserta')->get();

    	// mengirim data pegawai ke view index
		return view('index_nilaipeserta',['nilaipeserta' => $nilaipeserta]);
	}

    // method untuk menampilkan view form tambah pegawai
	public function tambah()
	{
		// memanggil view tambah
		return view('tambah_nilaipeserta');
	}

	// method untuk insert data ke table pegawai
	public function store(Request $request)
	{
		// insert data ke table pegawai
		DB::table('nilai_peserta')->insert([
			'nopeserta' => $request->nopeserta,
			'nilaiteori' => $request->nilaiteori,
			'nilaipraktek' => $request->nilaipraktek,
		]);
		// alihkan halaman ke halaman pegawai
		return redirect('/eas');
	}
}