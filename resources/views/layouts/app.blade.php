<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Inventaris Lab')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('equipments.index') }}">
                Inventaris Lab UCIC
            </a>
            <div class="navbar-nav ms-auto flex-row gap-3">
                <a class="nav-link {{ request()->routeIs('equipments.*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('equipments.index') }}">
                    Peralatan
                </a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}"
                   href="{{ route('categories.index') }}">
                    Kategori
                </a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
