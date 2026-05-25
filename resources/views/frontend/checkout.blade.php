<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Oluştur - MELY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/vendor.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/style.css') }}" />
</head>

<body class="bg-light">

<nav class="navbar bg-light border-bottom p-3">
    <div class="container-fluid">

        <a class="navbar-brand" href="{{ route('home') }}">
            <span style="font-size: 70px; color: black; font-weight: bold;">MELY</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menü</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav gap-3 text-uppercase">

                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link">Ana Sayfa</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.products') }}" class="nav-link">Ürünlerimiz</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.about') }}" class="nav-link">Hakkımızda</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.mission') }}" class="nav-link">Vizyon-Misyon</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.contact') }}" class="nav-link">İletişim</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.branches') }}" class="nav-link">Birimlerimiz</a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="nav-link">Sepetim</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a href="{{ route('my.orders') }}" class="nav-link">Siparişlerim</a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('profile.edit') }}" class="nav-link">Profilim</a>
                        </li>

                        @if(auth()->user()->role == 'admin')
                            <li class="nav-item">
                                <a href="{{ route('admin.index') }}" class="nav-link">Admin Paneli</a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a href="{{ route('logout.get') }}" class="nav-link text-danger">Çıkış Yap</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Giriş Yap</a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link">Üye Ol</a>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>

    </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-5">Sipariş Bilgileri</h1>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4">Teslimat ve Ödeme Bilgileri</h4>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Teslimat Adresi</label>
                            <textarea name="address" class="form-control" rows="4" required placeholder="Adresinizi giriniz"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kart Üzerindeki İsim</label>
                            <input type="text" class="form-control" placeholder="Melike Sari" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kart Numarası</label>
                            <input type="text" class="form-control" placeholder="0000 0000 0000 0000" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Son Kullanma Tarihi</label>
                                <input type="text" class="form-control" placeholder="12/28" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">CVV</label>
                                <input type="text" class="form-control" placeholder="123" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">
                            Ödemeyi Tamamla ve Sipariş Ver
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h4 class="mb-4">Sipariş Özeti</h4>

                    @foreach ($cart as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <span>{{ $item['price'] * $item['quantity'] }} TL</span>
                        </div>
                    @endforeach

                  <div class="mt-4">
    <p class="d-flex justify-content-between">
        <strong>Sepet Toplamı:</strong>
        <span>{{ number_format($total, 2, ',', '.') }} TL</span>
    </p>

    <p class="d-flex justify-content-between">
        <strong>Mevcut Bakiye:</strong>
        <span>{{ number_format($balance, 2, ',', '.') }} TL</span>
    </p>

    <p class="d-flex justify-content-between text-success">
        <strong>Kullanılan Bakiye:</strong>
        <span>-{{ number_format($usedBalance, 2, ',', '.') }} TL</span>
    </p>

    <hr>

    <h4 class="d-flex justify-content-between">
        <strong>Karttan Ödenecek:</strong>
        <span>{{ number_format($cardPayment, 2, ',', '.') }} TL</span>
    </h4>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>