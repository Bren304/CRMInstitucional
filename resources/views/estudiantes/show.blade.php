<x-app-layout>
    <div class="max-w-5xl mx-auto py-10">

        <!-- Título -->
        <div class="mb-6">
            <a href="{{ route('estudiantes.index') }}" 
               class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-2 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Volver a la lista
            </a>

            <h1 class="text-3xl font-bold text-gray-800">
                Información del Estudiante
            </h1>
            <p class="text-gray-600 mt-1">
                {{ $estudiante->nombre_completo }} — Código {{ $estudiante->codigo_estudiante }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Información Personal -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="font-semibold text-lg text-gray-700 mb-4">Información Personal</h2>
                
                <div class="space-y-2">
                    <p><span class="font-medium">DNI:</span> {{ $estudiante->dni }}</p>
                    <p><span class="font-medium">Nombre:</span> {{ $estudiante->nombre_completo }}</p>
                    <p><span class="font-medium">Correo:</span> {{ $estudiante->email }}</p>
                    <p><span class="font-medium">Teléfono:</span> {{ $estudiante->telefono ?? 'Sin registrar' }}</p>
                </div>
            </div>

            <!-- Información Académica -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="font-semibold text-lg text-gray-700 mb-4">Información Académica</h2>
                
                <div class="space-y-2">
                    <p><span class="font-medium">Facultad:</span> 
                        {{ optional($estudiante->facultad)->nombre ?? 'No asignada' }}
                    </p>
                    <p><span class="font-medium">Carrera:</span> 
                        {{ optional($estudiante->carrera)->nombre ?? 'No asignada' }}
                    </p>
                    <p><span class="font-medium">Semestre actual:</span> 
                        {{ $estudiante->semestre_actual ?? 'N/A' }}
                    </p>
                    <p><span class="font-medium">Promedio del semestre:</span> 
                        {{ $estudiante->promedio_semestre }}
                    </p>
                    <p><span class="font-medium">Promedio general:</span> 
                        {{ $estudiante->promedio_general }}
                    </p>
                </div>
            </div>

            <!-- Estado del estudiante -->
            <div class="bg-white shadow rounded-lg p-6 col-span-1 md:col-span-2">
                <h2 class="font-semibold text-lg text-gray-700 mb-4">Estado del Estudiante</h2>

                <span class="
                    px-3 py-1 rounded-full text-sm
                    @if($estudiante->estado === 'Activo') bg-green-100 text-green-700
                    @elseif($estudiante->estado === 'Inactivo') bg-yellow-100 text-yellow-700
                    @elseif($estudiante->estado === 'Graduado') bg-blue-100 text-blue-700
                    @elseif($estudiante->estado === 'Retirado') bg-red-100 text-red-700
                    @endif
                ">
                    {{ $estudiante->estado }}
                </span>

                <p class="mt-4 text-gray-600">
                    Última actualización: {{ $estudiante->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <!-- Información del Prospecto (si aplica) -->
            @if($estudiante->prospecto)
            <div class="bg-white shadow rounded-lg p-6 col-span-1 md:col-span-2">
                <h2 class="font-semibold text-lg text-gray-700 mb-4">Información del Prospecto</h2>

                <p class="text-gray-600 mb-3">
                    Este estudiante proviene del prospecto:
                </p>

                <div class="space-y-1">
                    <p><span class="font-medium">Nombre:</span> {{ $estudiante->prospecto->nombre_completo }}</p>
                    <p><span class="font-medium">Email:</span> {{ $estudiante->prospecto->email }}</p>
                    <p><span class="font-medium">Fecha de registro:</span> {{ $estudiante->prospecto->created_at->format('d/m/Y') }}</p>
                </div>

                <a href="{{ route('prospectos.show', $estudiante->prospecto->id) }}" 
                   class="mt-3 inline-block text-blue-600 hover:text-blue-800 text-sm">
                    Ver prospecto →
                </a>
            </div>
            @endif

        </div>

    </div>
</x-app-layout>
