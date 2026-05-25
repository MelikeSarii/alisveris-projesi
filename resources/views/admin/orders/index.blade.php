<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siparişler</title>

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
        <h1>Siparişler</h1>

        <table class="table table-bordered table-striped bg-white mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı</th>
                    <th>Toplam Tutar</th>
                    <th>Adres</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                    <th>İşlem</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? 'Kullanıcı yok' }}</td>
                        <td>{{ $order->total_price }} TL</td>
                        <td>{{ $order->address }}</td>

                        <td>
                            @if ($order->status == 'admin_onayi_bekliyor')
                                <span class="badge bg-warning text-dark">Admin Onayı Bekliyor</span>
                            @elseif ($order->status == 'urunler_tedarik_ediliyor')
                                <span class="badge bg-info text-dark">Ürünler Tedarik Ediliyor</span>
                            @elseif ($order->status == 'urunler_kutulaniyor')
                                <span class="badge bg-primary">Ürünler Kutulanıyor</span>
                            @elseif ($order->status == 'kargoya_verildi')
                                <span class="badge bg-secondary">Kargoya Verildi</span>
                            @elseif ($order->status == 'yola_cikti')
                                <span class="badge bg-dark">Yola Çıktı</span>
                            @elseif ($order->status == 'teslim_edildi')
                                <span class="badge bg-success">Teslim Edildi</span>
                                @elseif ($order->status == 'teslim_alindi')
    <span class="badge bg-success">Tamamlandı</span>
@elseif ($order->status == 'iptal_edildi')
    <span class="badge bg-danger">İptal Edildi</span>
@endif
                        </td>

                        <td>{{ $order->created_at }}</td>

                        <td>
                            <a href="{{ route('admin.orders.invoice', $order->id) }}" class="btn btn-primary btn-sm mb-1">
    Fatura
</a>
                            @if ($order->status != 'teslim_edildi' && $order->status != 'teslim_alindi')
                                <form action="{{ route('admin.orders.nextStatus', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success btn-sm">
                                        Durumu İlerle
                                    </button>
                                    
                                </form>
                                
                            @else
                                <span class="text-success">Tamamlandı</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/admin" class="btn btn-secondary">Geri Dön</a>
    </div>

</body>
</html>