<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Gudang Inventori</title>
    <!-- Menggunakan Bootstrap 5 CDN agar tampilan langsung rapi dan modern -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ route('dashboard') }}">Sistem Gudang</a>
            <div class="navbar-nav">
                <a class="nav-link text-white" href="{{ route('inventory.index') }}">Data Barang</a>
            </div>
        </div>
    </nav>

    <!-- Tempat isi konten halaman utama (index, create, edit) akan muncul -->
    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>