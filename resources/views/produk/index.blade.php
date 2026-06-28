<!DOCTYPE html>
<html>
<head>
    <title>CRUD Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Daftar Produk</h3>
        </div>

        <div class="card-body">

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('produk.create') }}" class="btn btn-success mb-3">
    + Tambah Produk
</a>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($produk as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="action">
                        <a href="{{ route('produk.edit', $p) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('produk.destroy', $p) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-delete" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
            </div>
    </div>
</div>
</body>
</html>
