<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ' студия')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar">
        <div class="container navbar-content">
            <a class="brand" href="{{ route('home') }}"> Студия "Fleurs de vesce"</a>

            <div class="nav-links">
                @auth
                    <span>Привет, <strong>{{ Auth::user()->name }}</strong>!</span>
                    <a href="{{ route('profile') }}">
                    <strong>{{ Auth::user()->name }}</strong>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Войти</a>
                    <a href="{{ route('register') }}" class="btn btn-light">Регистрация</a>
                    
                @endauth
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
