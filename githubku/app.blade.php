<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TokoKita' }}</title>
    <style>

    </style>
</head>
<body>
    <header class="header">
    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand">TokoKita</a>

        <div class="menu">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#produk">Produk</a>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn-header">
                Chat Admin
            </a>
        </div>
    </nav>
</header>
@yield('content')
<footer class="footer">
    <p>© {{ date('Y') }} TokoKita - Website Ecommerce Laravel 10 + Filament</p>
</footer>

</body>
</html>