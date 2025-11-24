<x-app-layout>
    <div class="max-w-3xl py-20 mx-auto text-black">

        <h1 class="text-2xl font-bold mb-6">Editar carrera</h1>

        <!-- Mensajes de error -->
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('carreras.update', $carrera->id) }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf
            @method('PUT')

            <!-- SNIES (solo lectura) -->
            <div class="mb-4">
                <label class="block font-medium">SNIES</label>
                <input type="text" name="SNIES" value="{{ $carrera->SNIES }}" readonly
                       class="w-full border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed">
            </div>

            <!-- Nombre -->
            <div class="mb-4">
                <label class="block font-medium">Nombre</label>
                <input type="text" name="nombre" value="{{ $carrera->nombre }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <!-- Descripción -->
            <div class="mb-4">
                <label class="block font-medium">Descripción</label>
                <textarea name="descripcion"
                          class="w-full border-gray-300 rounded-lg shadow-sm"
                          rows="3">{{ $carrera->descripcion }}</textarea>
            </div>

            <!-- Nivel -->
            <div class="mb-4">
                <label class="block font-medium">Nivel</label>
                <select name="nivel" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    <option {{ $carrera->nivel == 'Pregrado' ? 'selected' : '' }}>Pregrado</option>
                    <option {{ $carrera->nivel == 'Tecnológico' ? 'selected' : '' }}>Tecnológico</option>
                </select>
            </div>

            <!-- Modalidad -->
            <div class="mb-4">
                <label class="block font-medium">Modalidad</label>
                <input type="text" name="modalidad" value="{{ $carrera->modalidad }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required>
            </div>

            <!-- Duración -->
            <div class="mb-4">
                <label class="block font-medium">Duración (semestres)</label>
                <input type="number" name="duracion" value="{{ $carrera->duracion }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required min="1">
            </div>

            <!-- Créditos -->
            <div class="mb-4">
                <label class="block font-medium">Créditos</label>
                <input type="number" name="creditos" value="{{ $carrera->creditos }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm" required min="1">
            </div>

            <!-- Valores económicos -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-medium">Valor semestre</label>
                    <input type="number" name="valor_semestre" value="{{ $carrera->valor_semestre }}"
                           class="w-full border-gray-300 rounded-lg shadow-sm" required min="0">
                </div>

                <div>
                    <label class="block font-medium">Valor matrícula</label>
                    <input type="number" name="valor_matricula" value="{{ $carrera->valor_matricula }}"
                           class="w-full border-gray-300 rounded-lg shadow-sm" required min="0">
                </div>
            </div>

            <!-- Facultad -->
            <div class="mb-6">
                <label class="block font-medium">Facultad</label>
                <select name="facultad_id" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                    @foreach($facultades as $facultad)
                        <option value="{{ $facultad->id }}"
                            {{ $carrera->facultad_id == $facultad->id ? 'selected' : '' }}>
                            {{ $facultad->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Botones -->
            <div class="flex justify-between">
                <a href="{{ route('carreras.index') }}"
                   class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg shadow">
                    Cancelar
                </a>

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                    Actualizar carrera
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
