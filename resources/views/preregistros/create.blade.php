<x-guest-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto px-6">
            <div class="bg-white rounded-2xl shadow-lg p-2 border border-gray-100">
                
                {{-- Título principal --}}
                <h1 class="text-3xl font-bold text-center mb-8 text-uts-green">
                    Obtén más información
                </h1>

                <form action="{{ route('preregistros.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nombre --}}
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Nombre completo</label>
                        <input 
                            type="text" 
                            name="nombre_completo"
                            required
                            placeholder="Ej: Juan Pérez"
                            class="w-full border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-uts-green focus:border-uts-green"
                        />
                    </div>

                    {{-- DNI --}}
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Cédula o DNI</label>
                        <input
                            type="text"
                            name="dni"
                            required
                            placeholder="Ej: 123456789"
                            class="w-full border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-uts-green focus:border-uts-green"
                        />
                    </div>

                    {{-- Correo --}}
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Correo electrónico</label>
                        <input 
                            type="email" 
                            name="email"
                            required
                            placeholder="Ej: juan.perez@ejemplo.com"
                            class="w-full border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-uts-green focus:border-uts-green"
                        />
                    </div>

                    {{-- Teléfono --}}
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Teléfono</label>
                        <input 
                            type="tel" 
                            name="telefono"
                            placeholder="Ej: 3104567890"
                            required
                            pattern="[0-9]{7,10}"
                            class="w-full border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-uts-green focus:border-uts-green"
                        />
                        <small class="text-gray-500">Ingrese un número de 7 a 10 dígitos.</small>
                    </div>

                    {{-- Facultad --}}
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Facultad</label>
                        <select 
                            id="facultad_id" 
                            name="facultad_id" 
                            required
                            class="w-full border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-uts-green focus:border-uts-green"
                        >
                            <option value="">Seleccione una facultad</option>
                            @foreach ($facultades as $facultad)
                                <option value="{{ $facultad->id }}">{{ $facultad->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Carreras dinámicas --}}
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Programas de interés</label>

                        <div id="lista-carreras" 
                             class="mt-2 p-4 border border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-gray-600 text-sm">
                                Seleccione una facultad para ver las carreras
                            </p>
                        </div>
                    </div>

                    {{-- Botones --}}
                    <div class="text-center pt-4">
                        <a href="{{ url('/') }}">
                            <button type="button" 
                                class="bg-gray-200 text-black font-semibold py-2 px-6 rounded-lg shadow-md mr-3">
                                Volver
                            </button>
                        </a>

                        <button 
                            type="submit"
                            class="bg-uts-green text-white font-semibold py-2 px-6 rounded-lg shadow-md 
                                   hover:bg-green-700 transition">
                            Enviar información
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Script dinámico --}}
    <script>
        const selectFacultad = document.getElementById('facultad_id');
        const listaCarreras = document.getElementById('lista-carreras');

        selectFacultad.addEventListener('change', function () {
            const facultadId = this.value;

            listaCarreras.innerHTML =
                '<p class="text-gray-600 text-sm">Cargando carreras...</p>';

            if (facultadId) {
                fetch(`/api/carreras/facultad/${facultadId}`)
                    .then(response => {
                        if (!response.ok) throw new Error();
                        return response.json();
                    })
                    .then(carreras => {
                        if (!carreras.length) {
                            listaCarreras.innerHTML =
                                '<p class="text-gray-600 text-sm">No hay carreras disponibles.</p>';
                            return;
                        }

                        listaCarreras.innerHTML = '';

                        carreras.forEach(carrera => {
                            const wrapper = document.createElement('div');
                            wrapper.classList.add(
                                'flex', 'items-center', 'space-x-2', 'py-1'
                            );

                            wrapper.innerHTML = `
                                <input 
                                    type="checkbox" 
                                    name="carreras[]" 
                                    value="${carrera.id}"
                                    class="rounded text-uts-green border-gray-300 focus:ring-uts-green"
                                >
                                <label class="text-gray-700">${carrera.nombre}</label>
                            `;

                            listaCarreras.appendChild(wrapper);
                        });
                    })
                    .catch(() => {
                        listaCarreras.innerHTML =
                            '<p class="text-red-500 text-sm">Error al cargar carreras.</p>';
                    });
            } else {
                listaCarreras.innerHTML =
                    '<p class="text-gray-600 text-sm">Seleccione una facultad para ver las carreras</p>';
            }
        });
    </script>

</x-guest-layout>
