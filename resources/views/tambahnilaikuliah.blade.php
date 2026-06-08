<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Tambah Data Nilai Kuliah')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
<center>

<br />
<br />

<div class="card">
<div class="card-header">
Form Tambah Data Nilai Kuliah
</div>

<div class="card-body">
<form action="/nkstore" method="post">
{{ csrf_field() }}

<div class="row mb-3">
<label for="nrp" class="col-sm-2 col-form-label">NRP (6 Karakter)</label>
<div class="col-sm-10">
<input type="text" name="nrp" id="nrp" class="form-control" maxlength="6" required placeholder="Contoh: 220101">
</div>
</div>

<div class="row mb-3">
    <label for="nilaiangka" class="col-sm-2 col-form-label">Nilai Angka</label>
    <div class="col-sm-10">
    <input type="number" name="nilaiangka" id="nilaiangka" class="form-control" required placeholder="Contoh: 85">
    </div>
    </div>

<div class="row mb-3">
<label for="sks" class="col-sm-2 col-form-label">SKS</label>
<div class="col-sm-10">
<input type="number" name="sks" id="sks" class="form-control" required placeholder="Contoh: 4">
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
<a href="/nilaikuliah" class="btn btn-info"> Kembali</a>
</center>
@endsection
