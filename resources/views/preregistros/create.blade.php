<x-guest-layout>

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

                        {{-- Nombre --}}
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

                        {{-- DNI --}}
                        <div>
                            <label class="block font-medium text-gray-700">Cédula o DNI</label>
                            <input
                                type="text"
                                name="dni"
                                required
                                placeholder="Ej: 123456789"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-uts-green focus:ring-uts-green"
                            />
                        </div>

                        {{-- Correo --}}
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
                                required
                                pattern="[0-9]{7,10}"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            />
                            <small class="text-gray-500">Ingrese un número de 7 a 10 dígitos (solo números).</small>
                        </div>

                        {{-- Facultad --}}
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

                        {{-- Carreras dinámicas como checkboxes --}}
                        <div>
                            <label class="block font-medium text-gray-700">Programas de interés</label>

                            <div id="lista-carreras" class="mt-2 p-3 border border-gray-300 rounded-lg bg-gray-50">
                                <p class="text-gray-600 text-sm">Seleccione una facultad para ver las carreras</p>
                            </div>
                        </div>

                        {{-- Botones --}}
                        <div class="text-center mt-6">
                            <a href="{{ url('/dashboard') }}">
                                <button type="button" class="bg-gray-200 text-black font-semibold py-2 px-6 rounded-lg shadow-md">
                                    Volver
                                </button>
                            </a>
                            <button 
                                type="submit"
                                class="bg-uts-green hover:text-gray-400 text-white font-semibold py-2 px-6 rounded-lg shadow-md"
                            >
                                Enviar Información
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Script para cargar carreras dinámicamente --}}
    <script>
        const selectFacultad = document.getElementById('facultad_id');
        const listaCarreras = document.getElementById('lista-carreras');

        selectFacultad.addEventListener('change', function () {
            const facultadId = this.value;

            listaCarreras.innerHTML = '<p class="text-gray-600 text-sm">Cargando carreras...</p>';

            if (facultadId) {
                fetch(`/api/carreras/facultad/${facultadId}`)
                    .then(response => {
                        if (!response.ok) throw new Error('Error al obtener carreras');
                        return response.json();
                    })
                    .then(carreras => {
                        if (!carreras.length) {
                            listaCarreras.innerHTML = '<p class="text-gray-600 text-sm">No hay carreras disponibles para esta facultad.</p>';
                            return;
                        }

                        listaCarreras.innerHTML = '';

                        carreras.forEach(carrera => {
                            const wrapper = document.createElement('div');
                            wrapper.classList.add('flex', 'items-center', 'space-x-2', 'py-1');

                            wrapper.innerHTML = `
                                <input 
                                    type="checkbox" 
                                    name="carreras[]" 
                                    value="${carrera.id}"
                                    class="rounded text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                >
                                <label class="text-gray-700">${carrera.nombre}</label>
                            `;

                            listaCarreras.appendChild(wrapper);
                        });
                    })
                    .catch(() => {
                        listaCarreras.innerHTML = '<p class="text-red-500 text-sm">Error al cargar carreras.</p>';
                    });
            } else {
                listaCarreras.innerHTML = '<p class="text-gray-600 text-sm">Seleccione una facultad para ver las carreras</p>';
            }
        });
    </script>
</x-guest-layout>