@extends('template')

@section('title', 'Kode Soal nilai_peserta')

@section('konten')

<h2>Data Nilai Peserta</h2>

<br>

<a href="/nilaipesertatambah" class="btn btn-primary">
    Tambah Data
</a>

<br><br>

<table class="table table-striped table-hover">

    <tr>
        <th>ID</th>
        <th>No Peserta</th>
        <th>Nilai Teori</th>
        <th>Nilai Praktek</th>
        <th>Rata-rata</th>
        <th>Status</th>
    </tr>

    @foreach($nilaipeserta as $np)

    @php

        $rata = ($np->nilaiteori + $np->nilaipraktek) / 2;

        if ($rata >= 75) {
            $status = 'Lulus';
            $warna = 'background-color:green;color:white;';
        } else {
            $status = 'Gagal';
            $warna = 'background-color:red;color:white;';
        }

    @endphp

    <tr>
        <td>{{ $np->ID }}</td>
        <td>{{ $np->nopeserta }}</td>
        <td>{{ $np->nilaiteori }}</td>
        <td>{{ $np->nilaipraktek }}</td>
        <td>{{ $rata }}</td>

        <td style="{{ $warna }}">
            {{ $status }}
        </td>
    </tr>

    @endforeach

</table>

@endsection