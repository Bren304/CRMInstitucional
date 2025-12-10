<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100">
        <div class="container mx-auto px-4 py-8">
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
                            <a href="{{ route('carreras.index') }}"
                               class="ml-1 text-sm font-medium text-gray-700 hover:text-uts-green md:ml-2 transition-colors duration-200">
                                Carreras
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2">{{ $carrera->nombre }}</span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">Editar</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center mb-2">
                    <div class="p-3 rounded-full bg-gradient-to-r from-blue-100 to-blue-50 text-blue-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Editar Carrera</h1>
                        <p class="text-gray-700 mt-1">Actualice la información de la carrera {{ $carrera->nombre }}</p>
                    </div>
                </div>
            </div>

            <!-- Mensajes de error -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.342 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Corrija los siguientes errores:</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="max-w-5xl mx-auto">
                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Información de la Carrera</h2>
                        <p class="text-sm text-gray-600 mt-1">Actualice los campos necesarios</p>
                    </div>
                    
                    <form action="{{ route('carreras.update', $carrera->id) }}" method="POST" class="p-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Primera Fila: SNIES y Nombre -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- SNIES (solo lectura) -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="SNIES" class="block text-sm font-medium text-gray-900">
                                        SNIES *
                                    </label>
                                    <span class="text-xs text-gray-500">No modificable</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           id="SNIES" 
                                           name="SNIES" 
                                           readonly
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-900 cursor-not-allowed"
                                           value="{{ old('SNIES', $carrera->SNIES) }}">
                                </div>
                            </div>

                            <!-- Nombre -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="nombre" class="block text-sm font-medium text-gray-900">
                                        Nombre de la Carrera *
                                    </label>
                                    <span class="text-xs text-gray-500">Requerido</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           id="nombre" 
                                           name="nombre" 
                                           required
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('nombre', $carrera->nombre) }}">
                                </div>
                                @error('nombre')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Descripción -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-2">
                                <label for="descripcion" class="block text-sm font-medium text-gray-900">
                                    Descripción
                                </label>
                                <span class="text-xs text-gray-500">Opcional</span>
                            </div>
                            <div class="relative">
                                <div class="absolute top-3 left-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                    </svg>
                                </div>
                                <textarea id="descripcion" 
                                          name="descripcion" 
                                          rows="3"
                                          class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                          placeholder="Descripción de la carrera">{{ old('descripcion', $carrera->descripcion) }}</textarea>
                            </div>
                            @error('descripcion')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Segunda Fila: Nivel, Modalidad, Duración, Créditos -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                            <!-- Nivel -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="nivel" class="block text-sm font-medium text-gray-900">
                                        Nivel *
                                    </label>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    </div>
                                    <select id="nivel" 
                                            name="nivel" 
                                            required
                                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900 appearance-none bg-white">
                                        <option value="Pregrado" {{ old('nivel', $carrera->nivel) == 'Pregrado' ? 'selected' : '' }}>Pregrado</option>
                                        <option value="Tecnológico" {{ old('nivel', $carrera->nivel) == 'Tecnológico' ? 'selected' : '' }}>Tecnológico</option>
                                        <option value="Posgrado" {{ old('nivel', $carrera->nivel) == 'Posgrado' ? 'selected' : '' }}>Posgrado</option>
                                        <option value="Técnico" {{ old('nivel', $carrera->nivel) == 'Técnico' ? 'selected' : '' }}>Técnico</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('nivel')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Modalidad -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="modalidad" class="block text-sm font-medium text-gray-900">
                                        Modalidad *
                                    </label>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <select id="modalidad" 
                                            name="modalidad" 
                                            required
                                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900 appearance-none bg-white">
                                        <option value="Presencial" {{ old('modalidad', $carrera->modalidad) == 'Presencial' ? 'selected' : '' }}>Presencial</option>
                                        <option value="Virtual" {{ old('modalidad', $carrera->modalidad) == 'Virtual' ? 'selected' : '' }}>Virtual</option>
                                        <option value="Híbrida" {{ old('modalidad', $carrera->modalidad) == 'Híbrida' ? 'selected' : '' }}>Híbrida</option>
                                        <option value="Distancia" {{ old('modalidad', $carrera->modalidad) == 'Distancia' ? 'selected' : '' }}>Distancia</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('modalidad')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Duración -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="duracion" class="block text-sm font-medium text-gray-900">
                                        Duración (semestres) *
                                    </label>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <input type="number" 
                                           id="duracion" 
                                           name="duracion" 
                                           required
                                           min="1"
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('duracion', $carrera->duracion) }}">
                                </div>
                                @error('duracion')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Créditos -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="creditos" class="block text-sm font-medium text-gray-900">
                                        Créditos *
                                    </label>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                    </div>
                                    <input type="number" 
                                           id="creditos" 
                                           name="creditos" 
                                           required
                                           min="1"
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('creditos', $carrera->creditos) }}">
                                </div>
                                @error('creditos')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Tercera Fila: Valores económicos -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Valor Semestre -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="valor_semestre" class="block text-sm font-medium text-gray-900">
                                        Valor Semestre *
                                    </label>
                                    <span class="text-xs text-gray-500">En COP</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">$</span>
                                    </div>
                                    <input type="number" 
                                           id="valor_semestre" 
                                           name="valor_semestre" 
                                           required
                                           min="0"
                                           step="1000"
                                           class="pl-8 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('valor_semestre', $carrera->valor_semestre) }}">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 text-sm">COP</span>
                                    </div>
                                </div>
                                @error('valor_semestre')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Valor Matrícula -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="valor_matricula" class="block text-sm font-medium text-gray-900">
                                        Valor Matrícula *
                                    </label>
                                    <span class="text-xs text-gray-500">En COP</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">$</span>
                                    </div>
                                    <input type="number" 
                                           id="valor_matricula" 
                                           name="valor_matricula" 
                                           required
                                           min="0"
                                           step="1000"
                                           class="pl-8 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('valor_matricula', $carrera->valor_matricula) }}">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 text-sm">COP</span>
                                    </div>
                                </div>
                                @error('valor_matricula')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Cuarta Fila: Facultad -->
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-2">
                                <label for="facultad_id" class="block text-sm font-medium text-gray-900">
                                    Facultad *
                                </label>
                                <span class="text-xs text-gray-500">Requerido</span>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <select id="facultad_id" 
                                        name="facultad_id" 
                                        required
                                        class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900 appearance-none bg-white">
                                    <option value="" disabled>Seleccione una facultad</option>
                                    @foreach($facultades as $facultad)
                                        <option value="{{ $facultad->id }}" 
                                                {{ old('facultad_id', $carrera->facultad_id) == $facultad->id ? 'selected' : '' }}>
                                            {{ $facultad->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                            @error('facultad_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado (si existe) -->
                        @if(isset($carrera->estado))
                        <div class="mb-8 pt-6 border-t border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-medium text-gray-900">
                                    Estado de la Carrera
                                </label>
                            </div>
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center">
                                    <input type="radio" 
                                           id="estado_activo" 
                                           name="estado" 
                                           value="Activo"
                                           class="h-4 w-4 text-uts-green focus:ring-uts-green border-gray-300"
                                           {{ old('estado', $carrera->estado) == 'Activo' ? 'checked' : '' }}>
                                    <label for="estado_activo" class="ml-2 text-sm font-medium text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Activo
                                        </span>
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input type="radio" 
                                           id="estado_inactivo" 
                                           name="estado" 
                                           value="Inactivo"
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300"
                                           {{ old('estado', $carrera->estado) == 'Inactivo' ? 'checked' : '' }}>
                                    <label for="estado_inactivo" class="ml-2 text-sm font-medium text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Inactivo
                                        </span>
                                    </label>
                                </div>
                            </div>
                            @error('estado')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif

                        <!-- Botones -->
                        <div class="pt-6 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-uts-green to-green-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-uts-green">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Actualizar Carrera
                                </button>
                                
                                <a href="{{ route('carreras.show', $carrera) }}"
                                   class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Volver al Detalle
                                </a>
                                
                                <a href="{{ route('carreras.index') }}"
                                   class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Help Card -->
                <div class="mt-6 bg-blue-50 border border-blue-100 rounded-xl p-5">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-900">Información importante</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>El campo SNIES no se puede modificar ya que es un identificador único</li>
                                    <li>Los valores económicos deben ser ingresados en pesos colombianos (COP)</li>
                                    <li>La duración se especifica en semestres académicos</li>
                                    <li>Los cambios se reflejarán inmediatamente en el sistema</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>