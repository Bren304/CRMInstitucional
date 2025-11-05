<x-app-layout>
    <style>
        body {
            background-color: #111827 !important;
            color: #f9fafbff;
        }

        main {
            background-color: transparent !important;
        }

        .card {
            background-color: #ffffffcc;
            color: #111827;
            border-radius: 1rem;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-green {
            background-color: #08FB00FF;
            color: white;
            font-weight: 600;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-green:hover {
            background-color: #9FECD9FF;
            transform: scale(1.03);
        }

        h1,
        h2,
        h3 {
            color: #000000FF;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background-color: #111827;
            text-align: center;
            padding: 10px 0;
            font-size: 0.875rem;
            color: #9ca3af;
            border-top: 1px solid #1f2937;
            z-index: 50;
        }
    </style>

    <main class="flex-grow px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <br>
            <br>
            <h2 class="text-3xl font-bold mb-6 text-green-400">Panel Principal</h2>

            <p class="text-gray-300 mb-10 max-w-3xl">
                Bienvenido al <span class="text-green-400 font-semibold">CRM UTS</span>.
                Aquí puedes administrar los preregistros, estudiantes y usuarios del sistema.
            </p>
            <br>
            <div class="flex justify-center mb-10">
                <a href="{{ url('preregistros/create') }}" class="btn-green shadow-lg">
                    Crear nuevo preregistro
                </a>
            </div>

            <!-- Tarjetas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="card p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-green-700 mb-2">Estudiantes Registrados</h3>
                    <p class="text-4xl font-bold text-gray-800">128</p>
                </div>

                <div class="card p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-green-700 mb-2">Preregistros Pendientes</h3>
                    <p class="text-4xl font-bold text-gray-800">42</p>
                </div>

                <div class="card p-6 shadow-lg">
                    <h3 class="text-lg font-semibold text-green-700 mb-2">Usuarios Activos</h3>
                    <p class="text-4xl font-bold text-gray-800">8</p>
                </div>
            </div>
        </div>
    </main>
    <br>
    <footer class="text-center text-gray-500 text-sm py-6 bg-gray-900">
        © {{ date('Y') }} CRM UTS — Desarrollado por <span class="text-green-400 font-semibold">Unidad de Sistemas</span>
    </footer>
</x-app-layout>
