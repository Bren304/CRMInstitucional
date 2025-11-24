<x-app-layout>
    <div class="max-w-3xl mx-auto mt-20 bg-white text-black p-8 rounded shadow">

        <h2 class="text-xl font-bold mb-6">Crear Carrera</h2>

        <form action="{{ route('carreras.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-semibold">SNIES</label>
                <input type="text" name="SNIES" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nombre</label>
                <input type="text" name="nombre" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Descripción</label>
                <textarea name="descripcion" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-1 font-semibold">Nivel</label>
                    <select name="nivel" class="w-full border rounded p-2" required>
                        <option value="Pregrado">Pregrado</option>
                        <option value="Tecnológico">Tecnológico</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Modalidad</label>
                    <input type="text" name="modalidad" class="w-full border rounded p-2" required>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block mb-1 font-semibold">Duración (semestres)</label>
                    <input type="number" name="duracion" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Créditos</label>
                    <input type="number" name="creditos" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Facultad</label>
                    <select name="facultad_id" class="w-full border rounded p-2" required>
                        @foreach($facultades as $facultad)
                            <option value="{{ $facultad->id }}">{{ $facultad->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-1 font-semibold">Valor semestre</label>
                    <input type="number" name="valor_semestre" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Valor matrícula</label>
                    <input type="number" name="valor_matricula" class="w-full border rounded p-2" required>
                </div>
            </div>

            <button class="bg-uts-green text-white px-4 py-2 rounded shadow">Guardar</button>
        </form>
    </div>
</x-app-layout>
