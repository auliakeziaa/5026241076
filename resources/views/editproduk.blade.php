<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="mb-4">
        <h3>Edit Produk</h3>
    </div>

    <a href="/produk" class="btn btn-secondary mb-4">Kembali</a>

    @foreach($produk as $p)

    <div class="card">
        <div class="card-header">
            Form Edit Data Produk
        </div>

        <div class="card-body">
            <form action="/pupdate" method="post">
                {{ csrf_field() }}

                <input type="hidden" name="id" value="{{ $p->kodeproduk }}">

                <div class="row mb-3">
                    <label for="namaproduk" class="col-sm-2 col-form-label">Nama Produk</label>
                    <div class="col-sm-10">
                        <input
                            type="text"
                            name="namaproduk"
                            id="namaproduk"
                            class="form-control"
                            required
                            value="{{ $p->namaproduk }}"
                        >
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="stok" class="col-sm-2 col-form-label">Stok</label>
                    <div class="col-sm-10">
                        <input
                            type="number"
                            name="stok"
                            id="stok"
                            class="form-control"
                            required
                            value="{{ $p->stok }}"
                        >
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="harga" class="col-sm-2 col-form-label">Harga</label>
                    <div class="col-sm-10">
                        <input
                            type="number"
                            name="harga"
                            id="harga"
                            class="form-control"
                            required
                            value="{{ $p->harga }}"
                        >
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

    @endforeach

</div>

<!-- Bootstrap JS Optional -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>