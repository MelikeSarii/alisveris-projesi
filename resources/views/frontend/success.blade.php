<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Başarılı - MELY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5 text-center">
    <div class="card shadow-sm border-0 p-5">
        <h1 class="text-success">Siparişiniz Alındı</h1>

        <p class="mt-3">
            Siparişiniz admin onayı beklemektedir. Admin onayladıktan sonra sipariş durumunuzu takip edebilirsiniz.
        </p>

        <a href="{{ route('frontend.products') }}" class="btn btn-dark mt-3">
            Alışverişe Devam Et
        </a>
    </div>
</div>

</body>
</html>
