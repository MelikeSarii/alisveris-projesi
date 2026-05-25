<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim - MELY</title>
   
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
    <h1 class="text-center mb-5">Sepetim</h1>

    @if (count($cart) > 0)
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr>
                    <th>Fotoğraf</th>
                    <th>Ürün</th>
                    <th>Adet</th>
                    <th>Fiyat</th>
                    <th>Ara Toplam</th>
                    <th>İşlem</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($cart as $item)
                    <tr>
                        <td style="width: 120px;">
                            @if ($item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" style="width: 90px; height: 90px; object-fit: cover;">
                            @else
                                Fotoğraf yok
                            @endif
                        </td>

                        <td>{{ $item['name'] }}</td>

                        <td>{{ $item['quantity'] }}</td>

                        <td>{{ $item['price'] }} TL</td>

                        <td>{{ $item['price'] * $item['quantity'] }} TL</td>

                        <td>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Sepetten Çıkar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <h3>Toplam: {{ $total }} TL</h3>

            <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-secondary">
                    Sepeti Temizle
                </button>
            </form>

            <a href="{{ route('checkout.create') }}" class="btn btn-dark">
    Sipariş Oluştur
</a>
        </div>
    @else
        <div class="alert alert-warning text-center">
            Sepetiniz boş.
        </div>
    @endif
</div>
<script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
<script src="{{ asset('frontend/js/plugins.js') }}"></script>
<script src="{{ asset('frontend/js/SmoothScroll.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('frontend/js/script.min.js') }}"></script>
</body>
</html>