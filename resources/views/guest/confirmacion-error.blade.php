<x-guest-layout>
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 text-center">

                <div class="flex justify-center mb-4">
                    <svg class="w-16 h-16 text-red-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 9v3m0 4h.01M20.5 16.5a9 9 0 11-17 0 9 9 0 0117 0z" />
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-red-600 mb-3">
                    No se pudo confirmar tu correo
                </h1>

                <p class="text-gray-700 mb-6">
                    {{ $mensaje ?? 'Ocurrió un error inesperado al procesar tu solicitud de confirmación.' }}
                </p>

                <a href="/"
                   class="inline-block px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    Volver al inicio
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
