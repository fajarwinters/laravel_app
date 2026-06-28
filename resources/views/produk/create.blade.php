<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Tambah Produk</h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('produk.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success">
                            Simpan
                        </button>

                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                            Batal
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>