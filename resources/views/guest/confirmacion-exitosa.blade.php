<x-guest-layout>
    <div class="max-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-blue-50 to-white px-6 py-12">
        <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl p-8 text-center">
            
            <!-- Ícono dinámico -->
            <div class="flex justify-center mb-6">
                @if ($yaConfirmado ?? false)
                    <!-- Ícono amarillo de advertencia -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.366-.446.98-.446 1.347 0l6.857 8.36c.436.53.04 1.291-.673 1.291H2.073c-.713 0-1.109-.761-.673-1.29l6.857-8.36zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-2a.75.75 0 01-.75-.75V7a.75.75 0 011.5 0v3.25A.75.75 0 0110 11z" clip-rule="evenodd" />
                    </svg>
                @else
                    <!-- Ícono verde de éxito -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 9.414a1 1 0 011.414-1.414L9 12.293l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                @endif
            </div>

            <!-- Título -->
            <h1 class="text-3xl font-extrabold text-gray-800 mb-3">
                @if ($yaConfirmado ?? false)
                    Correo ya confirmado
                @else
                    ¡Confirmación Exitosa!
                @endif
            </h1>

            <!-- Mensaje -->
            <p class="text-gray-600 leading-relaxed mb-6">
                @if ($yaConfirmado ?? false)
                    Este correo electrónico ya había sido confirmado anteriormente.  
                    No necesitas realizar ninguna acción adicional.  
                    Puedes continuar navegando en el sitio o contactar con nosotros si requieres asistencia.
                @else
                    Tu correo ha sido confirmado correctamente.  
                    Ahora formas parte de nuestra base de interesados, y pronto uno de nuestros asesores se pondrá en contacto contigo para continuar el proceso de admisión.
                @endif
            </p>

            <!-- Botón -->
            <a href="{{ url('/') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md transition-transform transform hover:scale-105">
               Volver al inicio
            </a>
        </div>

        <p class="mt-10 text-gray-400 text-sm text-center">
            © {{ date('Y') }} — <span class="font-medium text-gray-500">UTS</span>. Todos los derechos reservados.
        </p>
    </div>
</x-guest-layout>
