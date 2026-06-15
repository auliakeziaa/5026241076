<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Data Produk')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <center>
	<br/>
	<br/>
    <form action="/pcari" method="GET">
        <input type="text" name="cari" placeholder="Cari Produk .." class="form-control">
        <input type="submit" value="CARI" class="btn btn-secondary" >
    </form>

	<br/>
	<table class="table table-striped table-hover">
		<tr>
			<th>Nama Produk</th>
			<th>Stok</th>
			<th>Harga</th>
			<th>Opsi</th>
		</tr>
		@foreach($produk as $p)
		<tr>
			<td>{{ $p->namaproduk }}</td>
			<td>{{ $p->stok }}</td>
			<td>{{ $p->harga }}</td>
			<td>
				<a href="/pedit/{{ $p->kodeproduk }}" class="btn btn-warning">Edit</a>
				|
				<a href="/phapus/{{ $p->kodeproduk }}" class ="btn btn-danger">Hapus</a>
			</td>

            <!--
            <td>
                {{ ($p->nilaiteori + $p->nilaipraktek)/2 }}
            </td>

            <td>

            @if((($p->nilaiteori + $p->nilaipraktek)/2) >= 75)

            <span style="background-color:green;color:white;padding:5px">
                Lulus
            </span>

            @else

            <span style="background-color:red;color:white;padding:5px">
                Gagal
            </span>

            @endif

            </td>
            -->

            <!--
            @foreach($nilai as $n)
            @php
            $rata = ($n->nilaiteori + $n->nilaipraktek) / 2;
            if ($rata >= 75) {
            $status =
            'Lulus';
            $warna =
            'background-color: green; color: white;';
            } else {
            $status =
            'Gagal';
            $warna =
            'background-color: red; color: white;';
            }
            @endphp
            <tr>
            <td>{{ $n->ID }}</td>
            <td>{{ $n->nopeserta }}</td>
            <td>{{ $n->nilaiteori }}</td>
            <td>{{ $n->nilaipraktek }}</td>
            <td>{{ $rata }}</td>
            <td style="{{ $warna }}">{{ $status }}</td>
            </tr>
            @endforeach
            -->
            
		</tr>
		@endforeach
	</table>
    <ul class="pagination" style="margin:20px 0">
        {{ $produk->links() }}
    </ul>
	<a href="/ptambah" class="btn btn-primary">Tambah Produk Baru</a>
</center>
@endsection
