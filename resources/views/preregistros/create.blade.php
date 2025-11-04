<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulario de primer contacto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Aquí va tu formulario --}}
                    <form action="{{ route('preregistros.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Campos -->
                        <div>
                            <label class="block font-medium text-gray-700">Nombre completo</label>
                            <input type="text" name="nombre_completo" required
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>

                        <div>
                            <label class="block font-medium text-gray-700">Correo electrónico</label>
                            <input type="email" name="email" required
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>

                        <!-- Facultad -->
                        <div>
                            <label class="block font-medium text-gray-700">Facultad</label>
                            <select id="facultad" name="facultad" required
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Seleccione una facultad</option>
                                @foreach ($facultades as $facultad)
                                    <option value="{{ $facultad->id }}">{{ $facultad->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Carrera -->
                        <div>
                            <label class="block font-medium text-gray-700">Programa de interés</label>
                            <select id="programa_interes" name="programa_interes"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Seleccione una carrera</option>
                            </select>
                        </div>

                        <div class="text-center mt-6">
                            <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md">
                                Enviar Prerregistro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('facultad').addEventListener('change', function() {
            const facultadId = this.value;
            const selectCarreras = document.getElementById('programa_interes');
            selectCarreras.innerHTML = '<option value="">Cargando...</option>';

            if (facultadId) {
                fetch(`/api/carreras/facultad/${facultadId}`)
                    .then(res => res.json())
                    .then(data => {
                        selectCarreras.innerHTML = '<option value="">Seleccione una carrera</option>';
                        data.forEach(carrera => {
                            const option = document.createElement('option');
                            option.value = carrera.SNIES;
                            option.textContent = carrera.nombre;
                            selectCarreras.appendChild(option);
                        });
                    });
            } else {
                selectCarreras.innerHTML = '<option value="">Seleccione una carrera</option>';
            }
        });
    </script>
</x-app-layout>
