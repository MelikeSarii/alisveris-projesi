<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Ürün Ekle</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="/admin" class="navbar-brand">Admin Paneli</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Yeni Ürün Ekle</h1>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
            <div class="mb-3">
                <label class="form-label">Ürün Adı</label>
                <input type="text" name="name" class="form-control" placeholder="Örn: Kahve Makinesi">           
             </div>

            <div class="mb-3">
                <label class="form-label">Açıklama</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Ürün açıklaması"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Fiyat</label>
                <input type="number" name="price" class="form-control" placeholder="Örn: 1250">
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock" class="form-control" placeholder="Örn: 10">
            </div>

            <div class="mb-3">
                <label class="form-label">Ürün Görseli</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Durum</label>
                <select name="is_active" class="form-select">
                  <option value="1">Satışta</option>
                <option value="0">Pasif</option>
               </select>
            </div>

           <button type="submit" class="btn btn-success">Kaydet</button>
            <a href="/admin/products" class="btn btn-secondary">Geri Dön</a>
        </form>
    </div>

</body>
</html>