{{--
    Archivo: resources/views/layouts/guest.blade.php
    Descripción: Layout base para las vistas públicas (login, register, etc.)
    Se aplica automáticamente mediante el componente <x-guest-layout>.
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Fuente y Tailwind --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Estilos personalizados globales para login/register --}}
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #111827;
            color: #f9fafb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Contenedor para los efectos de neón */
        body::before,
        body::after {
            content: '';
            position: fixed;
            pointer-events: none;
            z-index: 1;
        }

        /* Bordes superior e inferior */
        body::before {
            top: 0;
            left: 0;
            right: 0;
            height: 100%;
            background:
                /* Borde superior */
                linear-gradient(180deg,
                    rgba(31, 45, 55, 0.6) 1%,
                    transparent 10%),
                /* Borde inferior */
                linear-gradient(0deg,
                    rgba(31, 45, 55, 0.6) 1%,
                    transparent 10%);
            filter: blur(40px);
        }

        /* Bordes izquierdo y derecho */
        body::after {
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                /* Borde izquierdo */
                linear-gradient(90deg,
                    rgba(31, 45, 55, 0.6) 1%,
                    transparent 10%),
                /* Borde derecho */
                linear-gradient(270deg,
                    rgba(31, 45, 55, 0.6) 1%,
                    transparent 10%);
            filter: blur(40px);
        }

        .carta {
            background: rgba(0, 0, 0, 0.22);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 5px 32px 0 rgba(31, 38, 135, 0.26);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        input {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: .5rem;
            color: #000000FF;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.15);
            outline: none;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.5);
        }

        label {
            color: #FFFFFFFF;
            font-weight: 500;
        }

        a {
            color: #FFFFFFFF;
            transition: color 0.2s ease;
        }

        a:hover {
            color: #97F65CFF;
        }

        .btn-primario {
            background: linear-gradient(90deg, #08FB00FF, #97F65CFF);
            color: white;
            border: none;
            border-radius: 0.5rem;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-primario:hover {
            background: linear-gradient(90deg, #08FB00FF, #97F65CFF);
            transform: scale(1.03);
        }
    </style>
</head>

<body>
    <div class="font-sans text-gray-900 antialiased">
        {{ $slot }}
    </div>
</body>

</html>
