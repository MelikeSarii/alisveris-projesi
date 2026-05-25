<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Fatura - Sipariş #{{ $order->id }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none;
            }
        }

        body {
            background: #f8f9fa;
        }

        .invoice-box {
            background: white;
            padding: 30px;
            margin-top: 30px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="invoice-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>MELY</h1>
                <p class="mb-0">Mücevher Satış Sitesi</p>
                <p class="mb-0">contact@mely.com</p>
            </div>

            <div class="text-end">
                <h3>FATURA</h3>
                <p class="mb-0"><strong>Fatura No:</strong> INV-{{ $order->id }}</p>
                <p class="mb-0"><strong>Sipariş No:</strong> #{{ $order->id }}</p>
                <p class="mb-0"><strong>Tarih:</strong> {{ $order->created_at }}</p>
            </div>
        </div>

        <hr>

        <div class="mb-4">
            <h5>Müşteri Bilgileri</h5>
            <p class="mb-1"><strong>Ad Soyad:</strong> {{ $order->user->name ?? 'Kullanıcı yok' }}</p>
            <p class="mb-1"><strong>E-posta:</strong> {{ $order->user->email ?? '-' }}</p>
            <p class="mb-1"><strong>Teslimat Adresi:</strong> {{ $order->address }}</p>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Ürün</th>
                    <th>Adet</th>
                    <th>Birim Fiyat</th>
                    <th>Ara Toplam</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Ürün silinmiş' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2, ',', '.') }} TL</td>
                        <td>{{ number_format($item->price * $item->quantity, 2, ',', '.') }} TL</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end mt-4">
            <h4>Toplam Tutar: {{ number_format($order->total_price, 2, ',', '.') }} TL</h4>
        </div>

        <div class="mt-4">
            <p><strong>Durum:</strong> {{ $order->status }}</p>
            <p>Bu fatura, siparişin ödeme ve teslimat bilgilerinin sistemde kayıt altına alınması amacıyla oluşturulmuştur.</p>
        </div>

        <div class="no-print mt-4 d-flex gap-2">
            <button onclick="window.print()" class="btn btn-dark">
                Faturayı Yazdır
            </button>

            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                Siparişlere Dön
            </a>
        </div>

    </div>
</div>

</body>
</html>