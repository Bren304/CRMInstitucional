{{-- 
    Archivo: resources/views/auth/login.blade.php
    Descripción: Formulario de inicio de sesión.
    Usa el layout y los estilos definidos en guest.blade.php.
--}}

<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <img src="https://www.uts.edu.co/sitio/wp-content/uploads/2019/10/favicon-1-1.png"
             alt="Logo" style="max-width: 20%; height: 10;"/>
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-400">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Correo electrónico') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Contraseña') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center text-gray-300">
                    <x-checkbox id="remember_me" name="remember" class="border-gray-400" />
                    <span class="ms-2 text-sm">{{ __('Recordarme') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm" href="{{ route('password.request') }}">
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </a>
                @endif

                <x-button class="ms-4 btn-primario">
                    {{ __('Iniciar sesión') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
