<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>UDH - Torneos Deportivos</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts (Vite) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #617b9d;     /* Verde UDH */
            --secondary: #8bb1b1;   /* Dorado UDH */
        }

        body.welcome-body {
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), 
                    url("{{ asset('images/futbol.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: #ffffff;
            font-family: 'Nunito', sans-serif;
            display: flex;
            flex-direction: column;
        }

        .welcome-navbar {
            background-color: transparent !important;
            padding: 1.5rem 2rem;
        }

        .welcome-title {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }

        .welcome-subtitle {
            font-size: 1.3rem;
            color: #e0e0e0;
            max-width: 600px;
        }

        .btn-brand-primary {
            background-color: var(--primary);
            color: white !important;
            border: 2px solid var(--primary);
            font-weight: bold;
            padding: 10px 24px;
            border-radius: 6px;
        }

        .btn-brand-secondary {
            background-color: var(--secondary);
            color: #000 !important;
            border: 2px solid var(--secondary);
            font-weight: bold;
            padding: 10px 24px;
            border-radius: 6px;
        }
    </style>
</head>
<body class="welcome-body">

    <!-- Navegación Superior -->
    <nav class="welcome-navbar d-flex justify-content-between align-items-center">
        <div class="fw-bold fs-4 text-white">
            UDH - Torneos Deportivos
        </div>

        <div>
            @if (Route::has('login'))
                @auth
                    <!-- SOLO BOTÓN DE INICIO SI ESTÁ LOGUEADO -->
                    <a href="{{ url('/home') }}" class="btn btn-brand-secondary">Inicio</a>
                @else
                    <!-- LOGIN Y REGISTER SI ES INVITADO -->
                    <a href="{{ route('login') }}" class="btn btn-brand-primary me-2">Login</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-brand-secondary">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container flex-grow-1 d-flex flex-column justify-content-center align-items-center text-center">
        @auth
            <!-- Mensaje si está Autenticado -->
            <h1 class="welcome-title text-uppercase mb-3">Plataforma de Torneos Deportivos</h1>
            <p class="welcome-subtitle mb-4">
                Bienvenido de nuevo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->rol }}).
            </p>
            <div>
                <a href="{{ url('/home') }}" class="btn btn-brand-secondary btn-lg">Ir al Dashboard</a>
            </div>
        @else
            <!-- Mensaje para Invitados -->
            <h1 class="welcome-title text-uppercase mb-3">Sistema de Gestión de Torneos</h1>
            <p class="welcome-subtitle mb-4">
                Organiza encuentros, consulta el calendario deportivo y mantén el registro de tus campeonatos universitarios.
            </p>
            <div>
                <a href="{{ route('login') }}" class="btn btn-brand-primary btn-lg me-3">Iniciar Sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-brand-secondary btn-lg">Registrarse</a>
                @endif
            </div>
        @endauth
    </div>

    <!-- Pie de página -->
    <footer class="text-center py-3 text-white-50">
        <small>&copy; {{ date('Y') }} UDH - Torneos Deportivos</small>
    </footer>

</body>
</html>