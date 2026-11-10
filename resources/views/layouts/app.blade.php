<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts (Vite carga JS y CSS) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Estilos de Branding personalizados -->
    <style>
        :root {
            --primary: #617b9d;     /* Verde UDH */
            --accent: #64adab;      /* Turquesa */
            --bg-body: #F4F6F9;     /* Fondo de página */
            --text-main: #333333;   /* Texto principal */
        }

        body { 
            background-color: var(--bg-body) !important; 
            color: var(--text-main); 
        }

        nav.navbar { 
            background-color: var(--primary) !important; 
        }

        nav.navbar .navbar-brand, 
        nav.navbar .nav-link { 
            color: #ffffff !important; 
            font-weight: bold; 
        }

        .btn-primary { 
            background-color: var(--primary) !important; 
            border: none; 
        }
        
        .btn-secondary { 
            background-color: var(--secondary) !important; 
            border: none; 
            color: #000000 !important; 
        }

        .table thead { 
            background-color: var(--primary) !important; 
            color: #ffffff !important; 
        }

        h1, h2 { 
            color: var(--primary); 
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            @if(Auth::user()->rol === 'Organizador')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('organizador.torneos') }}">Gestionar Torneos</a>
                                </li>
                            @elseif(Auth::user()->rol === 'Participante')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('participante.calendario') }}">Mi Calendario</a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto align-items-center">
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
                            <li class="nav-item text-white fw-bold me-3">
                               User : {{ Auth::user()->name }} ({{ Auth::user()->rol }})
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-danger btn-sm fw-bold text-white ms-2" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Cerrar Sesión
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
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