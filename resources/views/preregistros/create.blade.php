<x-guest-layout>
    {{-- <link rel="stylesheet" href="{{ asset('css/preregistro.css') }}"> --}}

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulario de Prerregistro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('preregistros.store') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Campo: Nombre completo --}}
                        <div>
                            <label class="block font-medium text-gray-700">Nombre completo</label>
                            <input 
                                type="text" 
                                name="nombre_completo" 
                                required
                                placeholder="Ej: Juan Pérez"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                            />
                        </div>

                        {{-- Campo: Correo electrónico --}}
                        <div>
                            <label class="block font-medium text-gray-700">Correo electrónico</label>
                            <input 
                                type="email" 
                                name="email" 
                                required
                                placeholder="Ej: juan.perez@ejemplo.com"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                            />
                        </div>

                        {{-- Teléfono --}}
                        <div>
                            <label class="block font-medium text-gray-700">Teléfono</label>
                            <input 
                                type="tel" 
                                name="telefono"
                                placeholder="Ej: 3104567890"
                                pattern="[0-9]{7,10}"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <small class="text-gray-500">Ingrese un número de 7 a 10 dígitos (solo números).</small>
                        </div>

                        {{-- Campo: Facultad --}}
                        <div>
                            <label class="block font-medium text-gray-700">Facultad</label>
                            <select 
                                id="facultad_id" 
                                name="facultad_id" 
                                required
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Seleccione una facultad</option>
                                @foreach ($facultades as $facultad)
                                    <option value="{{ $facultad->id }}">{{ $facultad->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Campo: Programa de interés --}}
                        <div>
                            <label class="block font-medium text-gray-700">Programa de interés</label>
                            <select 
                                id="programa_interes" 
                                name="programa_interes"
                                class="w-full mt-1 border-gray-500 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Primero seleccione una facultad</option>
                            </select>
                        </div>

                        {{-- Botón de envío --}}
                        <div class="text-center mt-6">
                            <button class="bg-gray-200 text-black font-semibold py-2 px-6 rounded-lg shadow-md">
                                <a href="{{ url('/dashboard') }}">Volver</a>
                            </button>
                            <button 
                                type="submit"
                                class="bg-uts-green hover:text-gray-400 text-white font-semibold py-2 px-6 rounded-lg shadow-md"
                            >
                                Enviar Informcación
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Obtener referencias a los elementos del DOM
        const selectFacultad = document.getElementById('facultad_id');
        const selectCarreras = document.getElementById('programa_interes');

        // Escuchar cambios en el select de facultades
        selectFacultad.addEventListener('change', function() {
            const facultadId = this.value;
            selectCarreras.innerHTML = '<option value="">Cargando carreras...</option>';

            if (facultadId) {
                fetch(`/api/carreras/facultad/${facultadId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Error en la respuesta del servidor');
                        return response.json();
                    })
                    .then(carreras => {
                        selectCarreras.innerHTML = '<option value="">Seleccione una carrera</option>';
                        carreras.forEach(carrera => {
                            const option = document.createElement('option');
                            option.value = carrera.SNIES;
                            option.textContent = carrera.nombre;
                            selectCarreras.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error al cargar carreras:', error);
                        selectCarreras.innerHTML = '<option value="">Error al cargar carreras</option>';
                    });
            } else {
                selectCarreras.innerHTML = '<option value="">Primero seleccione una facultad</option>';
            }
        });
    </script>
</x-guest-layout>
