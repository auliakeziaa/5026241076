<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProdukDBController extends Controller
{
	public function index()
	{
    	// mengambil data dari table pegawai
		// $pegawai = DB::table('pegawai')->get(); //jika tidak pakai paginate
        $produk = DB::table('produk')->paginate(10);

    	// mengirim data pegawai ke view index
		return view('produk',['produk' => $produk]);

	}

    public function cari(Request $request)
	{
		// menangkap data pencarian
		$cari = $request->cari;

    		// mengambil data dari table pegawai sesuai pencarian data
		$produk = DB::table('produk')
		->where('namaproduk','like',"%".$cari."%")
		->paginate();

    		// mengirim data pegawai ke view index
		return view('produk',['produk' => $produk]);

	}

    	// method untuk menampilkan view form tambah pegawai
	public function tambah()
	{

		// memanggil view tambah
		return view('tambahproduk');

	}

	// method untuk insert data ke table pegawai
	public function store(Request $request)
	{
		// insert data ke table pegawai
		DB::table('produk')->insert([
			'namaproduk' => $request->namaproduk,
			'stok' => $request->stok,
			'harga' => $request->harga,
		]);
		// alihkan halaman ke halaman pegawai
		return redirect('/produk');

	}

	// method untuk edit data pegawai
	public function edit($id)
	{
		// mengambil data pegawai berdasarkan id yang dipilih
		$produk = DB::table('produk')->where('kodeproduk',$id)->get();
		// passing data pegawai yang didapat ke view edit.blade.php
		return view('editproduk',['produk' => $produk]);

	}

	// update data pegawai
	public function update(Request $request)
	{
		// update data pegawai
		DB::table('produk')->where('kodeproduk',$request->id)->update([
			'namaproduk' => $request->namaproduk,
			'stok' => $request->stok,
			'harga' => $request->harga,
		]);
		// alihkan halaman ke halaman pegawai
		return redirect('/produk');
	}

	// method untuk hapus data pegawai
	public function hapus($id)
	{
		// menghapus data pegawai berdasarkan id yang dipilih
		DB::table('produk')->where('kodeproduk',$id)->delete();

		// alihkan halaman ke halaman pegawai
		return redirect('/produk');
	}
}