<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100">
        <div class="container mx-auto px-4 py-8">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mt-20 mb-8">
                <div class="mb-6 md:mb-0">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Gestión de Usuarios</h1>
                    <p class="text-gray-700">Administra los usuarios del sistema</p>
                </div>
                
                <a href="{{ route('admin.usuarios.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-uts-green text-white font-medium rounded-lg shadow-md hover:bg-green-700 transition-all duration-200 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Crear Usuario
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total de Usuarios</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-uts-green">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-uts-green mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Activos</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->where('estado', true)->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Roles Únicos</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $users->pluck('role')->unique()->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Listado de Usuarios</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table id="usuariosTable" class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">ID</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Nombre</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Rol</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Estado</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($users as $user)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">#{{ $user->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $user->role->value == 'admin' ? 'bg-purple-100 text-purple-900' : 
                                               ($user->role->value == 'editor' ? 'bg-blue-100 text-blue-900' : 
                                               'bg-gray-100 text-gray-900') }}">
                                            {{ $user->role->value }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $user->estado ? 'bg-green-100 text-green-900' : 'bg-red-100 text-red-900' }}">
                                            {{ $user->estado ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('admin.usuarios.edit', $user) }}" 
                                               class="inline-flex items-center text-blue-700 hover:text-blue-900 transition-colors duration-200 font-semibold group">
                                                <svg class="w-4 h-4 mr-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Editar
                                            </a>
                                            
                                            <form method="POST" action="{{ route('admin.usuarios.destroy', $user) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        onclick="confirmDelete('{{ $user->name }}', this)"
                                                        class="inline-flex items-center text-red-700 hover:text-red-900 transition-colors duration-200 font-semibold group">
                                                    <svg class="w-4 h-4 mr-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Info Footer -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-700">
                    Mostrando <span class="font-semibold text-gray-900">{{ $users->count() }}</span> usuarios en total
                </p>
            </div>
        </div>
    </div>

    <!-- Solo DataTables CSS básico (sin botones) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <!-- jQuery + DataTables JS (sin botones) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#usuariosTable').DataTable({
                language: {
                    "search": "Buscar:",
                    "lengthMenu": "Mostrar _MENU_ usuarios por página",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
                    "infoEmpty": "Mostrando 0 a 0 de 0 usuarios",
                    "infoFiltered": "(filtrado de _MAX_ usuarios totales)",
                    "zeroRecords": "No se encontraron usuarios coincidentes",
                    "paginate": {
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                pageLength: 10,
                order: [[0, 'desc']],
                columnDefs: [
                    { orderable: false, targets: 5 } // Columna de acciones no ordenable
                ],
                // Configuración para asegurar texto negro en todos los elementos
                initComplete: function() {
                    // Asegurar que los elementos de DataTables tengan texto oscuro
                    $('.dataTables_length select').addClass('text-gray-900');
                    $('.dataTables_filter input').addClass('text-gray-900');
                    $('.dataTables_info').addClass('text-gray-900');
                    $('.dataTables_paginate a').addClass('text-gray-900 hover:text-gray-700');
                }
            });
            
            // Estilo adicional para asegurar texto negro
            $('.dataTables_wrapper').css('color', '#111827');
            $('.dataTables_wrapper input, .dataTables_wrapper select').css('color', '#111827');
        });

        function confirmDelete(userName, button) {
            if (confirm(`¿Estás seguro de que deseas eliminar al usuario "${userName}"? Esta acción no se puede deshacer.`)) {
                button.closest('form').submit();
            }
        }
    </script>

    <!-- Estilos adicionales para asegurar texto negro en DataTables -->
    <style>
        /* Sobrescribir estilos de DataTables para texto negro */
        #usuariosTable.dataTable {
            color: #111827 !important; /* gray-900 */
        }
        
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: #111827 !important;
        }
        
        .dataTables_wrapper input[type="search"],
        .dataTables_wrapper select {
            color: #111827 !important;
            border-color: #d1d5db !important;
        }
        
        .dataTables_wrapper input[type="search"]:focus {
            border-color: #C3D730 !important; /* uts-green */
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 168, 107, 0.1);
        }
        
        /* Asegurar que los textos dentro de la tabla sean negros */
        #usuariosTable tbody td {
            color: #111827 !important;
        }
        
        /* Estilos para paginación */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #C3D730 !important; /* uts-green */
            color: white !important;
            border-color: #C3D730 !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #f3f4f6 !important;
            color: #111827 !important;
        }
    </style>
</x-app-layout>