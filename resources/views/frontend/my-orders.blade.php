<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Siparişlerim - MELY</title>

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
    <h1 class="text-center mb-5">Siparişlerim</h1>

    @if ($orders->count() > 0)
        @foreach ($orders as $order)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between">
                    <span>Sipariş No: #{{ $order->id }}</span>
                    <span>{{ $order->created_at }}</span>
                </div>

                <div class="card-body">
                    <p><strong>Adres:</strong> {{ $order->address }}</p>
                    <p><strong>Toplam Tutar:</strong> {{ $order->total_price }} TL</p>

                    <p>
                        <strong>Durum:</strong>

                        @if ($order->status == 'admin_onayi_bekliyor')
                            <span class="badge bg-warning text-dark">Admin Onayı Bekliyor</span>
                        @elseif ($order->status == 'urunler_tedarik_ediliyor')
                            <span class="badge bg-info text-dark">Ürünleriniz Tedarik Ediliyor</span>
                        @elseif ($order->status == 'urunler_kutulaniyor')
                            <span class="badge bg-primary">Ürünleriniz Kutulanıyor</span>
                        @elseif ($order->status == 'kargoya_verildi')
                            <span class="badge bg-secondary">Ürünleriniz Kargoya Verildi</span>
                        @elseif ($order->status == 'yola_cikti')
                            <span class="badge bg-dark">Ürünleriniz Size Doğru Yola Çıktı</span>
                        @elseif ($order->status == 'teslim_edildi')
                            <span class="badge bg-success">Ürünleriniz Size Teslim Edilmiştir</span>
                        @elseif ($order->status == 'teslim_alindi')
                            <span class="badge bg-success">Teslim Aldınız</span>
                        @elseif ($order->status == 'iptal_edildi')
                            <span class="badge bg-danger">İptal Edildi</span>
                        @endif
                        
                    </p>

                    <h5 class="mt-4">Ürünler</h5>

                    <table class="table table-bordered mt-3">
                        <thead>
                            <tr>
                                <th>Ürün</th>
                                <th>Adet</th>
                                <th>Fiyat</th>
                                <th>Ara Toplam</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Ürün silinmiş' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->price }} TL</td>
                                    <td>{{ $item->price * $item->quantity }} TL</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
@if ($order->status == 'admin_onayi_bekliyor')
    <form action="{{ route('my.orders.cancel', $order->id) }}" method="POST" class="mb-2">
        @csrf
        @method('PATCH')

        <button type="submit" class="btn btn-danger">
            Siparişi İptal Et
        </button>
    </form>
@endif
                    @if ($order->status == 'teslim_edildi')
                        <form action="{{ route('my.orders.delivered', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success">
                                Ürünlerimi Teslim Aldım
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-warning text-center">
            Henüz siparişiniz bulunmamaktadır.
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