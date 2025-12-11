<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100">
        <div class="container mx-auto px-4 py-8 mt-20">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-uts-green transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('info.estudiantes.index') }}"
                               class="ml-1 text-sm font-medium text-gray-700 hover:text-uts-green md:ml-2 transition-colors duration-200">
                                Estudiantes
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">{{ $estudiante->nombre_completo }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-start justify-between mb-6">
                    <div class="mb-6 md:mb-0">
                        <div class="flex items-center mb-2">
                            <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-r from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-bold text-2xl mr-4">
                                {{ substr($estudiante->nombre_completo, 0, 1) }}
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">{{ $estudiante->nombre_completo }}</h1>
                                <div class="flex flex-wrap items-center gap-3 mt-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-uts-green/10 text-uts-green">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                        Código: {{ $estudiante->matricula }}
                                    </span>
                                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                        {{ $estudiante->estado == 'Activo' ? 'bg-green-100 text-green-900' : 
                                           ($estudiante->estado == 'Inactivo' ? 'bg-gray-100 text-gray-900' : 
                                           ($estudiante->estado == 'Graduado' ? 'bg-blue-100 text-blue-900' : 
                                           ($estudiante->estado == 'Retirado' ? 'bg-red-100 text-red-900' : 
                                           'bg-yellow-100 text-yellow-900'))) }}">
                                        {{ $estudiante->estado }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones -->
                    <div class="flex flex-col sm:flex-row gap-3">                        
                        <a href="{{ route('info.estudiantes.index') }}" 
                           class="inline-flex items-center justify-center px-5 py-2.5 bg-uts-green text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-uts-green">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Volver
                        </a>
                    </div>
                </div>
            </div>

            <!-- Grid de información -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Información Personal -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-blue-100">
                        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Información Personal
                        </h2>
                    </div>
                    <div class="p-6">
                        <dl class="space-y-4">
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">DNI:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">{{ $estudiante->dni }}</dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Nombre Completo:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">{{ $estudiante->nombre_completo }}</dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Correo Electrónico:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">
                                    <a href="mailto:{{ $estudiante->email }}" class="text-uts-green hover:text-green-800 transition-colors">
                                        {{ $estudiante->email }}
                                    </a>
                                </dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Teléfono:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">
                                    {{ $estudiante->telefono ?? 'Sin registrar' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Información Académica -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-green-100">
                        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                            Información Académica
                        </h2>
                    </div>
                    <div class="p-6">
                        <dl class="space-y-4">
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Facultad:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">{{ optional($estudiante->facultad)->nombre ?? 'No asignada' }}</dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Carrera:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">{{ optional($estudiante->carrera)->nombre ?? 'No asignada' }}</dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Semestre Actual:</dt>
                                <dd class="w-2/3 text-sm text-gray-900">{{ $estudiante->semestre_actual ?? 'N/A' }}</dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Promedio Semestre:</dt>
                                <dd class="w-2/3 text-sm font-semibold text-gray-900">
                                    {{ $estudiante->promedio_semestre }}
                                    @if($estudiante->promedio_semestre >= 4.0)
                                        <span class="ml-2 text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Excelente</span>
                                    @elseif($estudiante->promedio_semestre >= 3.0)
                                        <span class="ml-2 text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">Bueno</span>
                                    @else
                                        <span class="ml-2 text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">Regular</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="flex items-start">
                                <dt class="w-1/3 text-sm font-medium text-gray-600">Promedio General:</dt>
                                <dd class="w-2/3 text-sm font-bold text-gray-900">
                                    {{ $estudiante->promedio_general }}
                                    @if($estudiante->promedio_general >= 4.0)
                                        <span class="ml-2 text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Destacado</span>
                                    @elseif($estudiante->promedio_general >= 3.0)
                                        <span class="ml-2 text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-800">Satisfactorio</span>
                                    @else
                                        <span class="ml-2 text-xs px-2 py-1 rounded-full bg-amber-100 text-amber-800">A mejorar</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Información del Prospecto -->
                @if($estudiante->prospecto)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden lg:col-span-2">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-purple-100">
                        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            Información del Prospecto
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-gray-600 mb-4">
                                    Este estudiante fue registrado a partir de un prospecto
                                </p>
                                <dl class="space-y-3">
                                    <div class="flex items-start">
                                        <dt class="w-1/3 text-sm font-medium text-gray-600">Nombre:</dt>
                                        <dd class="w-2/3 text-sm text-gray-900">{{ $estudiante->prospecto->nombre_completo }}</dd>
                                    </div>
                                    <div class="flex items-start">
                                        <dt class="w-1/3 text-sm font-medium text-gray-600">Email:</dt>
                                        <dd class="w-2/3 text-sm text-gray-900">{{ $estudiante->prospecto->email }}</dd>
                                    </div>
                                    <div class="flex items-start">
                                        <dt class="w-1/3 text-sm font-medium text-gray-600">Fecha Registro:</dt>
                                        <dd class="w-2/3 text-sm text-gray-900">{{ $estudiante->prospecto->created_at->format('d/m/Y') }}</dd>
                                    </div>
                                </dl>
                            </div>
                            <div class="flex items-center justify-center md:justify-end">
                                <a href="{{ route('info.prospectos.show', $estudiante->prospecto->id) }}" 
                                   class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-purple-500 to-purple-600 text-white font-medium rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Ver Prospecto Completo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Información de Registro -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden lg:col-span-2">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                        <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Información de Registro
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="text-center">
                                <p class="text-sm text-gray-600">Fecha de Registro</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $estudiante->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm text-gray-600">Última Actualización</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $estudiante->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm text-gray-600">Tiempo Registrado</p>
                                <p class="text-lg font-semibold text-gray-900">
                                    {{ $estudiante->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>