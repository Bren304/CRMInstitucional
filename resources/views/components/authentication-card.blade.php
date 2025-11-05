{{-- 
    Archivo: resources/views/components/authentication-card.blade.php
    Descripción: Tarjeta central que envuelve el contenido de login y register.
    Se utiliza dentro de <x-guest-layout>.
--}}

<div class="carta w-full sm:max-w-md mt-6 px-6 py-4 overflow-hidden">
    {{ $logo ?? '' }}

    <div class="mt-4">
        {{ $slot }}
    </div>
</div>
