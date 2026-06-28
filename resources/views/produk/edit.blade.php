<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">Edit Produk</h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="{{ $produk->nama }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input
                                type="number"
                                name="harga"
                                class="form-control"
                                value="{{ $produk->harga }}"
                                required>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            Update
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