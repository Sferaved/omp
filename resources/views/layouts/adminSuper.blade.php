<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (function () {
            var key = 'omp-shipments-theme';
            function read() {
                try {
                    var saved = localStorage.getItem(key);
                    if (saved === 'light' || saved === 'dark') return saved;
                } catch (e) {}
                var match = document.cookie.match(/(?:^|; )omp_shipments_theme=(light|dark)/);
                if (match) return match[1];
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            function apply(theme, persist) {
                var dark = theme === 'dark';
                var root = document.documentElement;
                root.classList.toggle('theme-dark', dark);
                root.classList.toggle('theme-light', !dark);
                root.style.colorScheme = dark ? 'only dark' : 'only light';
                var meta = document.querySelector('meta[name="color-scheme"]');
                if (meta) meta.setAttribute('content', dark ? 'dark' : 'only light');
                if (persist) {
                    try { localStorage.setItem(key, theme); } catch (e) {}
                    document.cookie = 'omp_shipments_theme=' + theme + ';path=/;max-age=31536000;SameSite=Lax';
                }
                var button = document.getElementById('shipment-theme-toggle');
                if (button) {
                    button.textContent = dark ? 'Світла тема' : 'Темна тема';
                    button.setAttribute('aria-pressed', dark ? 'true' : 'false');
                }
            }
            apply(read(), false);
            document.addEventListener('click', function (event) {
                var button = event.target && event.target.closest && event.target.closest('#shipment-theme-toggle');
                if (!button) return;
                event.preventDefault();
                event.stopPropagation();
                apply(document.documentElement.classList.contains('theme-dark') ? 'light' : 'dark', true);
            }, true);
            document.addEventListener('DOMContentLoaded', function () {
                apply(read(), false);
            });
        })();
    </script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/left-nav-style.css') }}">
    <link href="{{ asset('css/appAdd.css') }}" rel="stylesheet">
    @if (View::hasSection('body-class'))
        <meta name="color-scheme" content="light">
        <link href="{{ asset('css/shipments-theme.css') }}?v=20261209d" rel="stylesheet">
    @endif
</head>
<body class="@yield('body-class')">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                @if (View::hasSection('body-class'))
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="shipment-theme-toggle" aria-pressed="false">Тема</button>
                @endif
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    @auth
                    <!-- Left Side Of Navbar -->
                    <input type="checkbox" id="nav-toggle" hidden>
                        <nav class="nav">

                            <label for="nav-toggle" class="nav-toggle" onclick></label>
                            <ul class="navbar-nav me-auto">
                                <li><a href="{{route('laratrust')}}">Laratrust</a></li>
                                <li><a href="{{route('homeUsers')}}">Users</a></li>
                                <li><a href="{{route('home')}}">Home</a></li>
                            </ul>
                    </nav>
                    @endauth

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

</body>

</html>
