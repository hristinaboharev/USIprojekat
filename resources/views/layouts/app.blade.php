<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'USI projekat')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color: #94B4C1;"    >
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pocetna') }}">Početna</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('zaposleni') }}">Zaposleni</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('sobe') }}">Sobe</a>
                </li>
            </ul>

            <!-- Link za login/logout sa desne strane -->
            <ul class="navbar-nav ml-auto">
                @auth
                    <!-- Ako je korisnik ulogovan, prikazi logout dugme -->
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" style="background-color: #E3E3E3; border: 1px solid #767676; border-radius: 5px; padding: 3px 15px; color: #1E1E1E; text-decoration: none;">Logout</button>
                        </form>
                    </li>
                @else
                    <!-- Ako korisnik nije ulogovan, prikazi login dugme -->
                    <li class="nav-item">
                        <a style="background-color: #E3E3E3; border: 1px solid #767676; border-radius: 5px; padding: 3px 15px; color: #1E1E1E; text-decoration: none;" href="{{ route('login') }}">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
