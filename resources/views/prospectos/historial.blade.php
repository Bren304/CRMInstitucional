<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 mt-20">

        {{-- Información del prospecto --}}
        <h1 class="text-2xl text-uts-green font-bold mb-6">
            {{ $prospecto->nombre_completo }}
        </h1>

        <div class="bg-white text-black shadow rounded p-5 mb-8">
            <p><strong>Email:</strong> {{ $prospecto->email }}</p>
            <p><strong>Teléfono:</strong> {{ $prospecto->telefono }}</p>
            @php
            $estado_text = match($prospecto->estado){
                0 => 'Inactivo',
                1 => 'Activo',
            }
            @endphp
            <p><strong>Estado:</strong> {{ $estado_text }}</p>
        </div>

        {{-- Formulario para añadir nota manual --}}
        <div class="bg-white text-black shadow rounded p-5 mb-8">
            <h2 class="text-xl font-bold mb-4">Agregar gestión</h2>

            <form action="{{ route('gestion.prospectos.historial.store', $prospecto->id) }}" method="POST">
                @csrf

                <label class="block mb-2 font-semibold">Tipo de acción</label>
                <select name="tipo" required
                    class="w-full border-gray-300 rounded-lg p-2 mb-4">
                    <option value="llamada">Llamada</option>
                    <option value="correo">Correo</option>
                    <option value="estado">Cambio de estado</option>
                    <option value="actualizacion">Actualización</option>
                    <option value="nota">Nota</option>
                </select>

                <label class="block mb-2 font-semibold">Descripción</label>
                <textarea name="descripcion" rows="3"
                    class="w-full border-gray-300 rounded-lg p-2 mb-4"
                    placeholder="Detalles de la gestión"></textarea>

                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Guardar
                </button>
            </form>
        </div>

        {{-- Historial --}}
        <div class="bg-white text-uts-green shadow rounded p-5">
            <h2 class="text-xl font-bold mb-4">Historial de acciones</h2>

            @forelse ($prospecto->historial as $item)
                <div class="border-b py-4">
                    <p class="font-semibold capitalize">
                        {{ $item->tipo }}
                    </p>

                    <p class="text-gray-700">{{ $item->descripcion }}</p>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $item->created_at->format('d/m/Y H:i') }}
                        — {{ $item->user->name ?? 'Sistema' }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">No hay registros en el historial.</p>
            @endforelse
        </div>

    </div>
</x-app-layout>