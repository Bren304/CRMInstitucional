<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100">
        <div class="container mt-20 mx-auto px-4 py-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.usuarios.index') }}" 
                           class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-uts-green transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-8.75a6 6 0 01-1.757 4.243 6 6 0 01-4.243 1.757"></path>
                            </svg>
                            Usuarios
                        </a>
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
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Editar Usuario</h1>
                        <p class="text-gray-700 mt-1">Actualice la información del usuario {{ $user->name }}</p>
                    </div>
                </div>
                
                <!-- User Info Badge -->
                <div class="mt-4 inline-flex items-center px-4 py-2 rounded-full bg-gray-100 text-gray-800 text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="font-medium">ID: {{ $user->id }}</span>
                    <span class="mx-2">•</span>
                    <span>Registrado: {{ $user->created_at->format('d/m/Y') }}</span>
                </div>
            </div>

            <div class="max-w-6xl mx-auto">
                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">Información del Usuario</h2>
                        <p class="text-sm text-gray-600 mt-1">Actualice los campos necesarios</p>
                    </div>
                    
                    <form action="{{ route('admin.usuarios.update', $user->id) }}" method="POST" class="p-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Primera Fila: Nombre y Email -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Nombre -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="name" class="block text-sm font-medium text-gray-900">
                                        Nombre Completo *
                                    </label>
                                    <span class="text-xs text-gray-500">Mínimo 3 caracteres</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           id="name" 
                                           name="name" 
                                           required
                                           minlength="3"
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('name', $user->name) }}">
                                </div>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="email" class="block text-sm font-medium text-gray-900">
                                        Correo Electrónico *
                                    </label>
                                    <span class="text-xs text-gray-500">Debe ser único</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           required
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900"
                                           value="{{ old('email', $user->email) }}">
                                </div>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Segunda Fila: Contraseña y Confirmar Contraseña -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Nueva Contraseña -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="password" class="block text-sm font-medium text-gray-900">
                                        Nueva Contraseña
                                    </label>
                                    <span class="text-xs text-gray-500">Opcional</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                    </div>
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           minlength="8"
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900 placeholder-gray-500"
                                           placeholder="Dejar vacío para mantener la actual">
                                    <button type="button" 
                                            onclick="togglePasswordVisibility('password')"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                                        <svg id="eyeIconPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-gray-600">
                                    <div class="flex items-center">
                                        <svg id="lengthCheck" class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span>8+ caracteres</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmar Contraseña -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-900">
                                        Confirmar Contraseña
                                    </label>
                                    <span class="text-xs text-gray-500">Opcional</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <input type="password" 
                                           id="password_confirmation" 
                                           name="password_confirmation" 
                                           minlength="8"
                                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900 placeholder-gray-500"
                                           placeholder="Confirmar nueva contraseña">
                                    <button type="button" 
                                            onclick="togglePasswordVisibility('password_confirmation')"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                                        <svg id="eyeIconConfirm" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <div class="mt-2 text-xs text-gray-600">
                                    <div class="flex items-center">
                                        <svg id="matchCheck" class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span>Las contraseñas coinciden</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tercera Fila: Rol y Programa -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Rol -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label for="role" class="block text-sm font-medium text-gray-900">
                                        Rol del Usuario *
                                    </label>
                                    <span class="text-xs text-gray-500">Permisos del sistema</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                        </svg>
                                    </div>
                                    <select id="role" 
                                            name="role" 
                                            required
                                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-uts-green focus:border-uts-green transition-all duration-200 text-gray-900 appearance-none bg-white">
                                        <option value="" disabled>Seleccione un rol</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->value }}" 
                                                    {{ old('role', $user->role->value) == $role->value ? 'selected' : '' }}>
                                                {{ ucfirst($role->value) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('role')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- PROGRAMA -->
                            <div id="programa_container" class="{{ $user->role->value === 'decano' ? 'hidden' : '' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="programa_id" class="block text-sm font-medium text-gray-900">
                                        Programa
                                    </label>
                                    <span class="text-xs text-gray-500">Opcional</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                    </div>

                                    <select id="programa_id"
                                            name="programa_id"
                                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg
                                                focus:ring-2 focus:ring-uts-green focus:border-uts-green
                                                text-gray-900 transition-all duration-200">
                                        <option value="">Sin programa</option>
                                        @foreach ($programas as $programa)
                                            <option value="{{ $programa->id }}"
                                                {{ old('programa_id', $user->programa_id) == $programa->id ? 'selected' : '' }}>
                                                {{ $programa->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- FACULTAD -->
                            <div id="facultad_container" class="{{ $user->role->value !== 'decano' ? 'hidden' : '' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="facultad_id" class="block text-sm font-medium text-gray-900">
                                        Facultad
                                    </label>
                                    <span class="text-xs text-gray-500">Solo para decanos</span>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m6 8h.01M6 18h.01M4 10h16M4 14h16M4 18h16"></path>
                                        </svg>
                                    </div>

                                    <select id="facultad_id"
                                            name="facultad_id"
                                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg
                                                focus:ring-2 focus:ring-uts-green focus:border-uts-green
                                                text-gray-900 transition-all duration-200">
                                        <option value="">Seleccione una facultad</option>
                                        @foreach ($facultades as $fac)
                                            <option value="{{ $fac->id }}"
                                                {{ old('facultad_id', $user->facultad_id) == $fac->id ? 'selected' : '' }}>
                                                {{ $fac->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Estado (si existe en el modelo) -->
                        @if(isset($user->active) || isset($user->status))
                        <div class="mb-8 pt-6 border-t border-gray-200">
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-sm font-medium text-gray-900">
                                    Estado del Usuario
                                </label>
                            </div>
                            <div class="flex items-center space-x-6">
                                <div class="flex items-center">
                                    <input type="radio" 
                                           id="active_yes" 
                                           name="active" 
                                           value="1"
                                           class="h-4 w-4 text-uts-green focus:ring-uts-green border-gray-300"
                                           {{ old('active', $user->active) ? 'checked' : '' }}>
                                    <label for="active_yes" class="ml-2 text-sm font-medium text-gray-900">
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
                                           id="active_no" 
                                           name="active" 
                                           value="0"
                                           class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300"
                                           {{ !old('active', $user->active) ? 'checked' : '' }}>
                                    <label for="active_no" class="ml-2 text-sm font-medium text-gray-900">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Inactivo
                                        </span>
                                    </label>
                                </div>
                            </div>
                            @error('active')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif

                        <!-- Botones -->
                        <div class="pt-6 border-t border-gray-200 mt-8">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-uts-green text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-uts-green">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                    </svg>
                                    Actualizar Información
                                </button>
                                
                                <a href="{{ route('admin.usuarios.index') }}"
                                   class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-red-500 hover:text-white transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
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
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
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
                                    <li>Si no desea cambiar la contraseña, deje los campos vacíos</li>
                                    <li>La nueva contraseña debe tener al menos 8 caracteres</li>
                                    <li>Al cambiar el rol, se modifican los permisos del usuario</li>
                                    <li>Los cambios se reflejarán inmediatamente en el sistema</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mostrar/ocultar contraseña
        function togglePasswordVisibility(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(fieldId === 'password' ? 'eyeIconPassword' : 'eyeIconConfirm');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }
        
        // Validación de contraseña en tiempo real
        const passwordField = document.getElementById('password');
        if (passwordField) {
            passwordField.addEventListener('input', function(e) {
                const password = e.target.value;
                const lengthCheck = document.getElementById('lengthCheck');
                const matchCheck = document.getElementById('matchCheck');
                const confirmPassword = document.getElementById('password_confirmation').value;
                
                // Validar longitud solo si hay contraseña
                if (password.length > 0) {
                    if (password.length >= 8) {
                        lengthCheck.classList.remove('text-gray-400');
                        lengthCheck.classList.add('text-green-600');
                    } else {
                        lengthCheck.classList.remove('text-green-600');
                        lengthCheck.classList.add('text-yellow-500');
                    }
                } else {
                    lengthCheck.classList.remove('text-green-600', 'text-yellow-500');
                    lengthCheck.classList.add('text-gray-400');
                }
                
                // Validar coincidencia solo si hay contraseña
                if (password.length > 0 && confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        matchCheck.classList.remove('text-gray-400', 'text-yellow-500');
                        matchCheck.classList.add('text-green-600');
                    } else {
                        matchCheck.classList.remove('text-green-600', 'text-gray-400');
                        matchCheck.classList.add('text-yellow-500');
                    }
                } else {
                    matchCheck.classList.remove('text-green-600', 'text-yellow-500');
                    matchCheck.classList.add('text-gray-400');
                }
            });
        }
        
        // Validar coincidencia de contraseñas
        const confirmPasswordField = document.getElementById('password_confirmation');
        if (confirmPasswordField) {
            confirmPasswordField.addEventListener('input', function(e) {
                const password = document.getElementById('password').value;
                const confirmPassword = e.target.value;
                const matchCheck = document.getElementById('matchCheck');
                
                if (password.length > 0 && confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        matchCheck.classList.remove('text-gray-400', 'text-yellow-500');
                        matchCheck.classList.add('text-green-600');
                    } else {
                        matchCheck.classList.remove('text-green-600', 'text-gray-400');
                        matchCheck.classList.add('text-yellow-500');
                    }
                } else {
                    matchCheck.classList.remove('text-green-600', 'text-yellow-500');
                    matchCheck.classList.add('text-gray-400');
                }
            });
        }

        const roleSelect = document.getElementById('role');
        const programaContainer = document.getElementById('programa_container');
        const facultadContainer = document.getElementById('facultad_container');

        function actualizarCampos() {
            const rol = roleSelect.value;

            if (rol === 'decanatura') {
                programaContainer.classList.add('hidden');
                facultadContainer.classList.remove('hidden');
            } else {
                facultadContainer.classList.add('hidden');
                programaContainer.classList.remove('hidden');
            }
        }

        roleSelect.addEventListener('change', actualizarCampos);
        actualizarCampos();

    </script>
</x-app-layout>