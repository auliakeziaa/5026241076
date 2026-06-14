<!-- Menghubungkan dengan view template master -->
@extends('template')

@section('title', 'Tugas PRA EAS')
<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <center>
	<br/>
	<br/>

    <form action="/bedakcari" method="GET">
        <input type="text" name="cari" placeholder="Cari Bedak .." class="form-control">
        <input type="submit" value="CARI" class="btn btn-secondary" >
    </form>

	<br/>
	<br/>
	<table class="table table-striped table-hover">
		<tr>
			<th>Kode Bedak</th>
			<th>Merk Bedak</th>
			<th>Stock Bedak</th>
			<th>Tersedia</th>
		</tr>
		@foreach($bedak as $b)
		<tr>
			<td>{{ $b->kodebedak }}</td>
			<td>{{ $b->merkbedak }}</td>
			<td>{{ $b->stockbedak }}</td>
			<td>{{ $b->tersedia }}</td>

            <td>
				<a href="/bedakedit/{{ $b->kodebedak }}" class="btn btn-warning">Edit</a>
				|
				<a href="/bedakhapus/{{ $b->kodebedak }}" class ="btn btn-danger">Hapus</a>
			</td>
		</tr>
		@endforeach
	</table>
	<a href="/bedaktambah" class="btn btn-primary">Tambah Bedak Baru</a>
</center>
@endsection
