<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürünler</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="/admin" class="navbar-brand">Admin Paneli</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm">
    Profilim
</a>
            <a href="{{ route('logout.get') }}" class="btn btn-danger btn-sm">Çıkış Yap</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Ürünler</h1>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
    Yeni Ürün Ekle
</a>
        </div>

        <table class="table table-bordered table-striped bg-white">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fotoğraf</th>
                    <th>Ürün Adı</th>
                    <th>Fiyat</th>
                    <th>Stok</th>
                    <th>Durum</th>
                    <th>İşlemler</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                        @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" width="80" alt="Ürün Fotoğrafı">
                         @else
                         Fotoğraf yok
                        @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }} TL</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if ($product->is_active)
                                <span class="badge bg-success">Satışta</span>
                            @else
                                <span class="badge bg-danger">Pasif</span>
                            @endif
                        </td>
                       <td>
    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">
        Düzenle
    </a>

    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm">
            Sil
        </button>
    </form>
</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>