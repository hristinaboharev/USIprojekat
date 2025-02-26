<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Moja Laravel Aplikacija')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('pocetna') }}">Početna</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="{{ route('zaposleni') }}">Zaposleni</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('sobe') }}">Sobe</a></li>
            </ul>
            <a href="{{ route('login') }}" class="btn btn-primary ms-auto">Login</a>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
