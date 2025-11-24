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
</head>

<body class="font-inter bg-white text-gray-50 min-h-screen flex items-center justify-center">
    <div class="font-sans text-gray-900 antialiased">
        <div class="bg-black/20 rounded-2xl p-8 shadow-2xl backdrop-blur-lg border border-white/20">
            {{ $slot }}
        </div>
    </div>
</body>

</html>