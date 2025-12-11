<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100 mt-20">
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
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">Estudiantes</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                    <div class="mb-6 md:mb-0">
                        <div class="flex items-center mb-2">
                            <div class="p-3 rounded-full bg-gradient-to-r from-green-100 to-green-50 text-uts-green mr-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Registro de Estudiantes</h1>
                                <p class="text-gray-700 mt-1">Gestión centralizada de información académica</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-uts-green">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-uts-green mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total Estudiantes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ count($estudiantes) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Activos</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $estudiantes->where('estado', 'Activo')->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Promedio General</p>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ number_format($estudiantes->avg('promedio_general') ?? 0, 2) }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amber-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-amber-100 text-amber-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Último Registro</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $estudiantes->last() ? $estudiantes->last()->created_at->format('d/m/Y') : '—' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Listado de Estudiantes</h2>
                    <p class="text-sm text-gray-600 mt-1">Mostrando {{ count($estudiantes) }} estudiantes registrados</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table id="tablaEstudiantes" class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Código</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Nombre</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">DNI</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Email</th>
                                @if(in_array(auth()->user()->role->value, ['admin','cae']))
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Facultad</th>
                                @endif
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Carrera</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Semestre</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Promedio</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Estado</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($estudiantes as $est)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $est->matricula }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                                {{ substr($est->nombre_completo, 0, 1) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-gray-900">{{ $est->nombre_completo }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $est->dni }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $est->email }}</td>
                                    @if(in_array(auth()->user()->role->value, ['admin','cae']))
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $est->facultad->nombre ?? '—' }}</td>
                                    @endif
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $est->carrera->nombre ?? '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $est->semestre_actual ?? '—' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        <div class="flex items-center">
                                            {{ $est->promedio_semestre }}
                                            @if($est->promedio_semestre > 3.5)
                                                <svg class="ml-2 w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            @elseif($est->promedio_semestre > 3.0)
                                                <svg class="ml-2 w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            @else
                                                <svg class="ml-2 w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.342 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $est->estado == 'Activo' ? 'bg-green-100 text-green-900' : 
                                               ($est->estado == 'Inactivo' ? 'bg-gray-100 text-gray-900' : 
                                               ($est->estado == 'Retirado' ? 'bg-red-100 text-red-900' : 
                                               'bg-blue-100 text-blue-900')) }}">
                                            {{ $est->estado }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('info.estudiantes.show', $est->id) }}" 
                                               class="inline-flex items-center text-uts-green hover:text-green-800 transition-colors duration-200 font-semibold group">
                                                <svg class="w-4 h-4 mr-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Ver
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-gray-700">
                            Total de estudiantes: <span class="font-semibold text-gray-900">{{ count($estudiantes) }}</span>
                        </p>
                        <div class="mt-2 sm:mt-0">
                            <span class="text-xs text-gray-500">
                                Última actualización: {{ now()->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <!-- jQuery + DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tablaEstudiantes').DataTable({
                language: {
                    "search": "Buscar estudiante:",
                    "lengthMenu": "Mostrar _MENU_ estudiantes por página",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ estudiantes",
                    "infoEmpty": "Mostrando 0 a 0 de 0 estudiantes",
                    "infoFiltered": "(filtrado de _MAX_ estudiantes totales)",
                    "zeroRecords": "No se encontraron estudiantes coincidentes",
                    "paginate": {
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                pageLength: 10,
                order: [[0, 'asc']],
                columnDefs: [
                    { orderable: false, targets: {{ in_array(auth()->user()->role->value, ['admin','cae']) ? 8 : 7 }} } // Columna de acciones no ordenable
                ],
                // Configuración para asegurar texto negro
                initComplete: function() {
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
    </script>

    <!-- Estilos adicionales para asegurar texto negro en DataTables -->
    <style>
        /* Sobrescribir estilos de DataTables para texto negro */
        #tablaEstudiantes.dataTable {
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
            border-color: #00a86b !important; /* uts-green */
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 168, 107, 0.1);
        }
        
        /* Asegurar que los textos dentro de la tabla sean negros */
        #tablaEstudiantes tbody td {
            color: #111827 !important;
        }
        
        /* Estilos para paginación */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #00a86b !important; /* uts-green */
            color: white !important;
            border-color: #00a86b !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #f3f4f6 !important;
            color: #111827 !important;
        }
    </style>
</x-app-layout>