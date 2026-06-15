<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Tambah Data Produk')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
<center>

<br />
<br />

<div class="card">
<div class="card-header">
Form Tambah Data Produk
</div>

<div class="card-body">
<form action="/pstore" method="post">
{{ csrf_field() }}

<div class="row mb-3">
<label for="kodeproduk" class="col-sm-2 col-form-label">Kode Produk</label>
<div class="col-sm-10">
<input type="number" name="kodeproduk" id="kodeproduk" class="form-control" required>
</div>
</div>

<div class="row mb-3">
    <label for="namaproduk" class="col-sm-2 col-form-label">Nama Produk</label>
    <div class="col-sm-10">
    <input type="text" name="namaproduk" id="namaproduk" class="form-control" required>
    </div>
    </div>

    <div class="row mb-3">
        <label for="stok" class="col-sm-2 col-form-label">Stok Produk</label>
        <div class="col-sm-10">
        <input type="number" name="stok" id="stok" class="form-control" required>
        </div>
        </div>

<div class="row mb-3">
<label for="harga" class="col-sm-2 col-form-label">Harga</label>
<div class="col-sm-10">
<input type="number" name="harga" id="harga" class="form-control" required>
</div>
</div>

<div class="row">
    <div class="offset-sm-2 col-sm-10">
    <input type="submit" value="Simpan Data" class="btn btn-primary">
    </div>
</div>

</form>
</div>
</div>
<br />
<br />
<a href="/produk" class="btn btn-info"> Kembali</a>
</center>
@endsection
