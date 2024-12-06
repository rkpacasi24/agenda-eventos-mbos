<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>agenda e inventario</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <!-- Styles -->
        <style>
            html, body {
                margin: 0;
                padding: 0;
                min-height: 100%;
                display: flex;
                flex-direction: column;
                font-family: Figtree, sans-serif;
                background-color: #f8f9fa;
            }

            body {
                flex: 1;
            }

            .navbar {
                background-color: #e3dede;
                padding: 15px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            }

            .navbar a {
                text-decoration: none;
                font-weight: bold;
                color: #333;
                margin: 0 15px;
            }

            .navbar a:hover {
                color: #007bff;
            }

            .navbar-brand img {
                height: 40px;
            }

            .main-content {
                flex: 1; /* Hace que el contenido principal ocupe el espacio disponible */
                text-align: center;
                margin-top: 50px;
            }

            footer {
                background-color: #222;
                color: #fff;
                text-align: center;
                padding: 10px 0;
            }
        </style>
    </head>
    <body>
        <!-- Inicio de Navegación -->
        <div class="navbar">
            <a href="#" class="navbar-brand">
                <img src="vendor/adminlte/dist/img/MBOSblue.png" alt="MBOS">
            </a>
            <div>
                <a href="#inicio">Inicio</a>
                <!-- El enlace Acceso redirige a la ruta de login o dashboard -->
                <a href="{{ Route::has('login') ? (Auth::check() ? url('/dashboard') : route('login')) : '#' }}">Acceso</a>
            </div>
        </div>
        <!-- Fin de Navegación -->

        <!-- Contenido principal -->
        <div class="main-content">
            <h1>Bienvenido</h1>
            <p></p>
        </div>
        

        <!-- Pie de página -->
        <footer>
            Copyright © {{ date('Y') }} Misión Boliviana Occidental Sur MBOS.
        </footer>
    </body>
</html>
