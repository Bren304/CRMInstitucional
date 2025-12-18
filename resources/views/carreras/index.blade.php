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
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">Gestión de Carreras</span>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Gestión de Carreras</h1>
                                <p class="text-gray-700 mt-1">Administra las carreras académicas de la institución</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('carreras.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-uts-green text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-uts-green focus:ring-opacity-50">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Nueva Carrera
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-uts-green">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-uts-green mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total Carreras</p>
                            <p class="text-2xl font-bold text-gray-900">{{ count($carreras) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Facultades</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $carreras->pluck('facultad_id')->unique()->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Niveles Académicos</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $carreras->pluck('nivel')->unique()->count() }}</p>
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
                            <p class="text-sm text-gray-600">Última Actualización</p>
                            <p class="text-lg font-bold text-gray-900">
                                {{ $carreras->isNotEmpty() ? $carreras->last()->updated_at->format('d/m/Y') : '—' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Listado de Carreras</h2>
                    <p class="text-sm text-gray-600 mt-1">Filtre, ordene y pagine las carreras registradas</p>
                </div>
                
                @if($carreras->isNotEmpty())
                <div class="p-6">
                    <!-- DataTable Container -->
                    <table id="carrerasTable" class="w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">SNIES</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Nombre de la Carrera</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Programa</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Facultad</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Nivel</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Estado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($carreras as $carrera)
                                <tr class="border-t border-gray-200 hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $carrera->SNIES }}</td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm font-semibold text-gray-900">{{ $carrera->nombre }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            @if(isset($carrera->codigo))
                                                Código: {{ $carrera->codigo }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-900">
                                            {{ $carrera->programa->nombre }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-900">
                                            {{ $carrera->facultad->nombre }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $carrera->nivel == 'Pregrado' ? 'bg-blue-100 text-blue-900' : 
                                               ($carrera->nivel == 'Posgrado' ? 'bg-purple-100 text-purple-900' : 
                                               'bg-green-100 text-green-900') }}">
                                            {{ $carrera->nivel }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ isset($carrera->estado) && $carrera->estado == '1' ? 'bg-green-100 text-green-900' : 
                                               (isset($carrera->estado) && $carrera->estado == '0' ? 'bg-red-100 text-red-900' : 
                                               'bg-gray-100 text-gray-900') }}">
                                               
                                            {{ isset($carrera->estado) 
                                                ? ($carrera->estado == '1' ? 'Activo' : 'Inactivo') 
                                                : 'Activo' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('carreras.edit', $carrera->id) }}" 
                                               class="inline-flex items-center px-3 py-1.5 text-xs bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg transition-colors duration-200 font-medium group">
                                                <svg class="w-3 h-3 mr-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Editar
                                            </a>
                                            
                                            @if($carrera->estudiante_count == 0)
                                            <form method="POST" action="{{ route('carreras.destroy', $carrera->id) }}" class="inline" 
                                                  onsubmit="return confirmDeleteCarrera('{{ $carrera->nombre }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-3 py-1.5 text-xs bg-red-50 text-red-700 hover:bg-red-100 rounded-lg transition-colors duration-200 font-medium group">
                                                    <svg class="w-3 h-3 mr-1 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Eliminar
                                                </button>
                                            </form>
                                            @else
                                            <span class="inline-flex items-center px-3 py-1.5 text-xs bg-gray-50 text-gray-400 cursor-not-allowed rounded-lg" 
                                                  title="Esta carrera tiene estudiantes asociados">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.342 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                Bloqueado
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <!-- Empty State -->
                <div class="px-6 py-12 text-center">
                    <div class="mx-auto max-w-md">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 mb-4">
                            <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No hay carreras registradas</h3>
                        <p class="text-gray-500 mb-6">Comienza creando la primera carrera académica de la institución</p>
                        <a href="{{ route('carreras.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-uts-green to-green-600 text-white font-medium rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Crear Primera Carrera
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">

    <!-- jQuery + DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#carrerasTable').DataTable({
                responsive: true,
                paging: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                language: {
                    "search": "Buscar carrera:",
                    "lengthMenu": "Mostrar _MENU_ carreras por página",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ carreras",
                    "infoEmpty": "Mostrando 0 a 0 de 0 carreras",
                    "infoFiltered": "(filtrado de _MAX_ carreras totales)",
                    "zeroRecords": "No se encontraron carreras coincidentes",
                    "paginate": {
                        "first": "Primera",
                        "last": "Última",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                order: [[1, 'asc']], // Ordenar por nombre por defecto
                columnDefs: [
                    { 
                        responsivePriority: 1, 
                        targets: 1 // Nombre de la carrera - prioridad alta
                    },
                    { 
                        responsivePriority: 2, 
                        targets: 5 // Acciones - prioridad alta
                    },
                    { 
                        responsivePriority: 3, 
                        targets: 0 // SNIES - prioridad media
                    },
                    { 
                        responsivePriority: 4, 
                        targets: 3 // Nivel - prioridad media
                    },
                    { 
                        responsivePriority: 5, 
                        targets: 2 // Facultad - prioridad baja
                    },
                    { 
                        responsivePriority: 6, 
                        targets: 4 // Estado - prioridad baja
                    },
                    { 
                        orderable: false, 
                        targets: 5 // Columna de acciones no ordenable
                    }
                ],
                // Configuración para evitar scroll horizontal
                scrollX: false,
                autoWidth: true,
                // Configuración para asegurar texto negro
                initComplete: function() {
                    $('.dataTables_length select').addClass('text-gray-900 border-gray-300 rounded-lg px-3 py-1');
                    $('.dataTables_filter input').addClass('text-gray-900 border border-gray-300 rounded-lg px-3 py-1 focus:border-uts-green focus:ring-uts-green');
                    $('.dataTables_info').addClass('text-gray-900');
                    $('.dataTables_paginate a').addClass('text-gray-900 hover:text-gray-700 border border-gray-300 rounded-lg px-3 py-1 hover:bg-gray-50');
                    
                    // Estilo para el select de paginación
                    $('.dataTables_length select').css({
                        'color': '#111827',
                        'border-color': '#d1d5db',
                        'border-radius': '0.5rem',
                        'padding': '0.25rem 0.75rem'
                    });
                    
                    // Estilo para el input de búsqueda
                    $('.dataTables_filter input').css({
                        'color': '#111827',
                        'border-color': '#d1d5db',
                        'border-radius': '0.5rem',
                        'padding': '0.25rem 0.75rem',
                        'width': '200px'
                    }).focus(function() {
                        $(this).css('border-color', '#00a86b', 'box-shadow', '0 0 0 3px rgba(0, 168, 107, 0.1)');
                    });
                }
            });
            
            // Forzar que la tabla ocupe el ancho completo y tenga texto negro
            $('.dataTables_wrapper').css({
                'color': '#111827',
                'width': '100%'
            });
            
            // Estilo para las celdas de la tabla
            $('#carrerasTable').css('color', '#111827');
            
            // Estilo para los botones de paginación activos
            $('.dataTables_wrapper .paginate_button.current').css({
                'background-color': '#00a86b',
                'color': 'white',
                'border-color': '#00a86b'
            });
        });

        function confirmDeleteCarrera(carreraNombre) {
            return confirm(`¿Está seguro de que desea eliminar la carrera "${carreraNombre}"? Esta acción no se puede deshacer.`);
        }
    </script>

    <!-- Estilos adicionales para DataTables -->
    <style>
        /* Asegurar que la tabla ocupe todo el ancho */
        #carrerasTable {
            width: 100% !important;
            table-layout: auto;
        }
        
        /* Evitar que las celdas sean demasiado anchas */
        #carrerasTable td {
            max-width: 200px;
            word-wrap: break-word;
        }
        
        /* Ajustar el ancho de las columnas específicas */
        #carrerasTable th:nth-child(1) { width: 100px; } /* SNIES */
        #carrerasTable th:nth-child(2) { width: 250px; } /* Nombre */
        #carrerasTable th:nth-child(3) { width: 150px; } /* Facultad */
        #carrerasTable th:nth-child(4) { width: 120px; } /* Nivel */
        #carrerasTable th:nth-child(5) { width: 100px; } /* Estado */
        #carrerasTable th:nth-child(6) { width: 150px; } /* Acciones */
        
        /* Estilos para DataTables */
        .dataTables_wrapper .dataTables_filter {
            float: right;
            margin-bottom: 1rem;
        }
        
        .dataTables_wrapper .dataTables_length {
            float: left;
            margin-bottom: 1rem;
        }
        
        .dataTables_wrapper .dataTables_info {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        
        .dataTables_wrapper .dataTables_paginate {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        
        /* Estilos para la tabla responsiva */
        .dataTables_wrapper .dataTables_scroll {
            overflow: visible !important;
        }
        
        /* Para pantallas pequeñas, DataTables Responsive mostrará la tabla verticalmente */
        @media screen and (max-width: 768px) {
            #carrerasTable {
                display: block;
            }
            
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_length {
                float: none;
                text-align: left;
            }
        }
    </style>
</x-app-layout>