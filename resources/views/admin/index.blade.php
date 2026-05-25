<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

   <nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Admin Paneli</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
             <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                Ana Sayfaya Git
            </a>
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm">
    Profilim
</a>

            <button type="submit" class="btn btn-outline-light btn-sm">
                Çıkış Yap
            </button>
        </form>
    </div>
</nav>

    <div class="container mt-4">
        <h1>Yönetim Paneli</h1>
        <p>Buradan ürünleri, kullanıcıları ve siparişleri yöneteceğiz.</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <a href="{{ route('admin.products.index') }}" class="text-decoration-none text-dark">
                <div class="card">
                    <div class="card-body">
                        <h5>Ürünler</h5>
                        <p>Ürün ekleme, silme ve güncelleme işlemleri.</p>
                    </div>
                </div>
                </a>
            </div>
   
            <div class="col-md-4">
                <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-dark">
                <div class="card">
                    <div class="card-body">
                        <h5>Kullanıcılar</h5>
                        <p>Kullanıcıları görüntüleme ve yönetme işlemleri.</p>
                    </div>
                </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.orders.index') }}" class="text-decoration-none text-dark">
                <div class="card">
                    <div class="card-body">
                        <h5>Siparişler</h5>
                        <p>Sipariş takip ve onaylama işlemleri.</p>
                    </div>
                </div>
            </a>
            </div>
        </div>
    </div>

</body>
</html>