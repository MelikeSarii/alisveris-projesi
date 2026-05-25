<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcılar</title>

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
        <h1>Kullanıcılar</h1>

        <table class="table table-bordered table-striped bg-white mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad Soyad</th>
                    <th>E-posta</th>
                    <th>Rol</th>
                    <th>Durum</th>
                    <th>Kayıt Tarihi</th>
                    <th>İşlemler</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            @if ($user->role == 'admin')
                                <span class="badge bg-primary">Admin</span>
                            @else
                                <span class="badge bg-secondary">User</span>
                            @endif
                        </td>

                        <td>
                            @if ($user->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Pasif</span>
                            @endif
                        </td>

                        <td>{{ $user->created_at }}</td>

                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                Düzenle
                            </a>

                            <form action="{{ route('admin.users.toggleStatus', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')

                                @if ($user->is_active)
                                    <button type="submit" class="btn btn-secondary btn-sm">Pasif Yap</button>
                                @else
                                    <button type="submit" class="btn btn-success btn-sm">Aktif Yap</button>
                                @endif
                            </form>

                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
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

        <a href="/admin" class="btn btn-secondary">Geri Dön</a>
    </div>

</body>
</html>