<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página principal</title>
    @vite('resources/css/app.css') <!-- Si usas Tailwind -->
</head>
<body class="bg-gray-100 text-gray-800">
    <!-- Navbar -->
    <nav class="bg-white shadow p-4 flex justify-between">
        <h1 class="text-xl font-bold">Mi CRM</h1>
        <div>
            <a href="{{ route('login') }}" class="mr-4">Login</a>
            <a href="{{ route('register') }}">Registrar</a>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="flex items-center justify-center h-screen">
        <div class="bg-white shadow rounded-lg p-8 w-96">
            <h2 class="text-2xl font-semibold mb-6 text-center">Bienvenido</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block text-sm">Correo</label>
                    <input type="email" id="email" name="email" required
                        class="w-full border rounded p-2">
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm">Contraseña</label>
                    <input type="password" id="password" name="password" required
                        class="w-full border rounded p-2">
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Iniciar sesión
                </button>
            </form>
        </div>
    </div>
</body>
</html>
