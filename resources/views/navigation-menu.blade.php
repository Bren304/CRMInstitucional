<!-- resources/views/layouts/navigation.blade.php -->

<header class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo y nombre -->
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/Logo-UTS.png') }}" alt="UTS Logo" class="h-8 w-8">
            <h1 class="text-2xl font-bold text-green-400">CRM UTS</h1>
        </div>

        <!-- Navegación -->
        <nav class="space-x-8 text-sm font-medium">
            <a href="{{ route('dashboard') }}" 
               class="text-gray-300 hover:text-green-400 transition">Dashboard</a>

            <a href="{{ url('preregistros/create') }}" 
               class="text-gray-300 hover:text-green-400 transition">Preregistros</a>

            <a href="#" class="text-gray-300 hover:text-green-400 transition">Reportes</a>

            <a href="#" class="text-gray-300 hover:text-green-400 transition">Usuarios</a>
        </nav>

        <!-- Usuario y logout -->
        <div class="flex items-center space-x-3">
            <span class="text-gray-400 text-sm">Hola, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-sm transition">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</header>
