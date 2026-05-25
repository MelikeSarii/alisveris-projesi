<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Düzenle</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="/admin" class="navbar-brand">Admin Paneli</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Ürün Düzenle</h1>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Ürün Adı</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Açıklama</label>
                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Fiyat</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Mevcut Fotoğraf</label><br>

                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="120" alt="Ürün Fotoğrafı">
                @else
                    <p>Fotoğraf yok</p>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Yeni Fotoğraf Seç</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Durum</label>
                <select name="is_active" class="form-select">
                    <option value="1" {{ $product->is_active ? 'selected' : '' }}>Satışta</option>
                    <option value="0" {{ !$product->is_active ? 'selected' : '' }}>Pasif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Güncelle</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Geri Dön</a>
        </form>
    </div>

</body>
</html>