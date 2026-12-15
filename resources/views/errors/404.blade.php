<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Data Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-danger">404</h1>
        <p class="lead mb-4">Data atau halaman yang Anda cari tidak ditemukan.</p>
        <a href="{{ route('equipments.index') }}" class="btn btn-primary">
            Kembali ke Daftar Peralatan
        </a>
    </div>
</body>
</html>
