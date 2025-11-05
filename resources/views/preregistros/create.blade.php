<x-app-layout>
    {{-- 
        ================================================
        VINCULACIÓN DE ESTILOS PERSONALIZADOS
        ================================================
        
        IMPORTANTE: Este link carga el archivo CSS desde public/css/
        NO requiere compilación con Vite/Webpack.
        
        Para modificar los estilos, edita: public/css/preregistro.css
        Los cambios se verán inmediatamente al recargar la página.
    --}}
    <link rel="stylesheet" href="{{ asset('css/preregistro.css') }}">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulario de Prerregistro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- 
                        ================================================
                        FORMULARIO DE PRERREGISTRO
                        ================================================
                        
                        Este formulario permite a los usuarios prerregistrarse
                        seleccionando una facultad y un programa de interés.
                        
                        FLUJO:
                        1. Usuario completa nombre y email
                        2. Usuario selecciona una facultad
                        3. JavaScript carga las carreras de esa facultad
                        4. Usuario selecciona una carrera
                        5. Se envía el formulario
                    --}}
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

                        {{-- Campo: Facultad --}}
                        <div>
                            <label class="block font-medium text-gray-700">Facultad</label>
                            <select 
                                id="facultad" 
                                name="facultad" 
                                required
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Seleccione una facultad</option>
                                @foreach ($facultades as $facultad)
                                    <option value="{{ $facultad->id }}">{{ $facultad->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Campo: Programa de interés (se llena dinámicamente) --}}
                        <div>
                            <label class="block font-medium text-gray-700">Programa de interés</label>
                            <select 
                                id="programa_interes" 
                                name="programa_interes"
                                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Primero seleccione una facultad</option>
                            </select>
                        </div>

                        {{-- Botón de envío --}}
                        <div class="text-center mt-6">
                            <button 
                                type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md"
                            >
                                Enviar Prerregistro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 
        ================================================
        SCRIPT: CARGA DINÁMICA DE CARRERAS POR FACULTAD
        ================================================
        
        FUNCIONALIDAD:
        Cuando el usuario selecciona una facultad, este script realiza
        una petición AJAX para obtener las carreras asociadas.
        
        API ENDPOINT: /api/carreras/facultad/{id}
        MÉTODO: GET
        RESPUESTA ESPERADA: 
        [
            { "SNIES": "12345", "nombre": "Ingeniería de Sistemas" },
            { "SNIES": "67890", "nombre": "Medicina" }
        ]
        
        MANEJO DE ERRORES:
        - Si la petición falla, muestra "Error al cargar carreras"
        - Los errores se registran en la consola del navegador
    --}}
    <script>
        // Obtener referencias a los elementos del DOM
        const selectFacultad = document.getElementById('facultad');
        const selectCarreras = document.getElementById('programa_interes');

        // Escuchar cambios en el select de facultades
        selectFacultad.addEventListener('change', function() {
            const facultadId = this.value;  // Obtener el ID de la facultad seleccionada
            
            // Mostrar mensaje de carga
            selectCarreras.innerHTML = '<option value="">Cargando carreras...</option>';

            // Si se seleccionó una facultad válida
            if (facultadId) {
                // Realizar petición AJAX a la API
                fetch(`/api/carreras/facultad/${facultadId}`)
                    .then(response => {
                        // Verificar si la respuesta es exitosa
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        return response.json();
                    })
                    .then(carreras => {
                        // Limpiar el select y agregar opción por defecto
                        selectCarreras.innerHTML = '<option value="">Seleccione una carrera</option>';
                        
                        // Agregar cada carrera como opción
                        carreras.forEach(carrera => {
                            const option = document.createElement('option');
                            option.value = carrera.SNIES;        // Valor = código SNIES
                            option.textContent = carrera.nombre;  // Texto visible = nombre
                            selectCarreras.appendChild(option);
                        });
                    })
                    .catch(error => {
                        // Manejo de errores
                        console.error('Error al cargar carreras:', error);
                        selectCarreras.innerHTML = '<option value="">Error al cargar carreras</option>';
                    });
            } else {
                // Si no hay facultad seleccionada, resetear el select de carreras
                selectCarreras.innerHTML = '<option value="">Primero seleccione una facultad</option>';
            }
        });
    </script>
</x-app-layout>
