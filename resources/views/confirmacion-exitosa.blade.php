<<<<<<< HEAD
<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-blue-50 to-white px-6 py-12">
        <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg p-8 text-center">
            <div class="flex justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 9.414a1 1 0 011.414-1.414L9 12.293l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 mb-4">¡Confirmación Exitosa!</h1>

            <p class="text-gray-600 mb-6">
                Tu correo ha sido confirmado correctamente. Ahora formas parte de nuestra base de interesados
                y pronto uno de nuestros asesores se pondrá en contacto contigo para continuar el proceso de admisión.
            </p>

            <a href="{{ url('/') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-black font-semibold px-6 py-3 rounded-lg shadow-md transition-all">
                Volver al inicio
            </a>
        </div>

        <p class="mt-8 text-gray-400 text-sm">
            © {{ date('Y') }} — Tu Institución Educativa. Todos los derechos reservados.
        </p>
    </div>
</x-guest-layout>
=======
@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-blue-50 to-white px-6 py-12">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg p-8 text-center">
        <div class="flex justify-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 9.414a1 1 0 011.414-1.414L9 12.293l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-4">¡Confirmación Exitosa!</h1>
        <p class="text-gray-600 mb-6">
            Tu correo ha sido confirmado correctamente. Ahora formas parte de nuestra base de interesados
            y pronto uno de nuestros asesores se pondrá en contacto contigo para continuar el proceso de admisión.
        </p>

        <a href="{{ url('/') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition-all">
           Volver al inicio
        </a>
    </div>

    <p class="mt-8 text-gray-400 text-sm">
        © {{ date('Y') }} — Tu Institución Educativa. Todos los derechos reservados.
    </p>
</div>
@endsection
>>>>>>> Views
