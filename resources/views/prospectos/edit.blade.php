<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto text-black">

        <h2 class="text-2xl font-bold mb-4 text-gray-800">Editar Prospecto</h2>

        <form action="{{ route('gestion.prospectos.update', $prospecto->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div>
                <label class="block text-gray-700 font-medium">Nombre completo</label>
                <input type="text" name="nombre_completo" value="{{ old('nombre_completo', $prospecto->nombre_completo) }}"
                       class="w-full mt-1 p-2 border rounded-lg">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 font-medium">Correo</label>
                <input type="email" name="email" value="{{ old('email', $prospecto->email) }}"
                       class="w-full mt-1 p-2 border rounded-lg">
            </div>

            <!-- Teléfono -->
            <div>
                <label class="block text-gray-700 font-medium">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $prospecto->telefono) }}"
                       class="w-full mt-1 p-2 border rounded-lg">
            </div>

            <!-- Facultad -->
            <div>
                <label class="block text-gray-700 font-medium">Facultad</label>

                <select name="facultad_id" id="facultad_id" class="w-full mt-1 p-2 border rounded-lg">
                    <option value="">Seleccione una facultad</option>

                    @foreach ($facultades as $facultad)
                        <option value="{{ $facultad->id }}"
                            {{ $prospecto->facultad_id == $facultad->id ? 'selected' : '' }}>
                            {{ $facultad->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Carreras -->
            <div>
                <label class="block font-medium text-gray-700">Programas de interés</label>

                <div id="lista-carreras" class="mt-2 p-3 border border-gray-300 rounded-lg bg-gray-50">
                    <p class="text-gray-600 text-sm">Seleccione una facultad para ver las carreras</p>
                </div>
            </div>

            <!-- Estado seguimiento -->
            <div>
                <label class="block text-gray-700 font-medium">Estado de seguimiento</label>

                <select name="estado_seguimiento" class="w-full mt-1 p-2 border rounded-lg">
                    @foreach (['Nuevo', 'Confirmado', 'Después', 'Cancelado', 'Perdido'] as $estado)
                        <option value="{{ $estado }}"
                            {{ $prospecto->estado_seguimiento === $estado ? 'selected' : '' }}>
                            {{ $estado }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Botón -->
            <div class="pt-4">
                <button class="px-6 py-2 bg-uts-green text-white rounded-lg hover:bg-green-700 transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>

    <!-- Script -->
    <script>
        const selectFacultad = document.getElementById('facultad_id');
        const listaCarreras = document.getElementById('lista-carreras');

        // Carreras seleccionadas del prospecto (desde PHP → JS)
        const carrerasSeleccionadas = @json($carrerasSeleccionadas);

        function cargarCarreras(facultadId) {
            listaCarreras.innerHTML = '<p class="text-gray-600 text-sm">Cargando carreras...</p>';

            fetch(`/api/carreras/facultad/${facultadId}`)
                .then(r => r.json())
                .then(carreras => {
                    if (!carreras.length) {
                        listaCarreras.innerHTML = '<p class="text-gray-600 text-sm">No hay carreras para esta facultad.</p>';
                        return;
                    }

                    listaCarreras.innerHTML = "";

                    carreras.forEach(carrera => {
                        const wrapper = document.createElement("div");
                        wrapper.classList.add("flex", "items-center", "space-x-2", "py-1");

                        const checked = carrerasSeleccionadas.includes(carrera.id) ? "checked" : "";

                        wrapper.innerHTML = `
                            <input type="checkbox" name="carreras[]" value="${carrera.id}"
                                   class="rounded text-indigo-600 border-gray-300"
                                   ${checked}>
                            <label class="text-gray-700">${carrera.nombre}</label>
                        `;

                        listaCarreras.appendChild(wrapper);
                    });
                });
        }

        // Cargar carreras al cambiar facultad
        selectFacultad.addEventListener('change', () => {
            if (selectFacultad.value) {
                cargarCarreras(selectFacultad.value);
            }
        });

        // Cargar automáticamente al entrar a la vista
        if (selectFacultad.value) {
            cargarCarreras(selectFacultad.value);
        }
    </script>
</x-app-layout>
