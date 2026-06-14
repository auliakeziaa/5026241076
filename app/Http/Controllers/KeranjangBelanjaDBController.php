<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangBelanjaDBController extends Controller
{
	public function index()
	{
    	//mengambil data dari table
		$keranjangbelanja = DB::table('keranjangbelanja')->get(); //tidak pakai paginate

    	//mengirim data ke view index
		return view('keranjangbelanja',['keranjangbelanja' => $keranjangbelanja]);
	}

    //method untuk menampilkan view form tambah data
	public function tambah()
	{
		//memanggil view tambah
		return view('tambahkeranjangbelanja');
	}

	//method untuk insert data ke table
	public function store(Request $request)
	{
		//insert data ke table
		DB::table('keranjangbelanja')->insert([
			'KodeBarang' => $request->kodebarang,
			'Jumlah' => $request->jumlah,
			'Harga' => $request->harga,
		]);

		//kembali ke halaman index
		return redirect('/keranjangbelanja');
	}

    //method hapus data/batal
    public function hapus($id)
    {
        //menghapus data berdasarkan id yg dipilih
        DB::table('keranjangbelanja')->where('ID',$id)->delete();

        //kembali ke halaman index
        return redirect('/keranjangbelanja');
    }
}