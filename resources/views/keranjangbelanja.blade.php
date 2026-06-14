<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Data Keranjang Belanja')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <center>
	<br/>
	<br/>

	<br/>
	<br/>
	<table class="table table-striped table-hover">
		<tr>
			<th>Kode Pembelian</th>
			<th>Kode Barang</th>
			<th>Jumlah Pembelian</th>
			<th>Harga per Item</th>
			<th>Total</th>
			<th>Action</th>
		</tr>
		@foreach($keranjangbelanja as $kb)
		<tr>
			<td>{{ $kb->ID }}</td>
			<td>{{ $kb->KodeBarang }}</td>
			<td>{{ $kb->Jumlah }}</td>

            <!-- Format Harga -->
            <td>
                {{ number_format($kb->Harga,0,',','.') }}
            </td>
            <!-- Format & Rumus Total -->
            <td>
                {{ number_format($kb->Jumlah * $kb->Harga,0,',','.') }}
            </td>

            <!-- Tombol Hapus -->
            <td>
                <a href="/kbtambah" class="btn btn-primary">
                    Beli
                </a>
                <a href="/kbhapus/{{ $kb->ID }}"
                   class="btn btn-danger">
                    Batal
                </a>
            </td>
		</tr>
		@endforeach
	</table>
</center>
@endsection
