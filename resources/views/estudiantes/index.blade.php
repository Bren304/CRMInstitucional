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
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Listado de Estudiantes</h2>
                            <p class="text-sm text-gray-600 mt-1">Filtre, ordene y busque estudiantes registrados</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <!-- DataTable Container -->
                    <div class="overflow-x-auto text-gray-900">
                        <table id="estudiantesTable" class="w-full table-auto border-collapse">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Código</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">DNI</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Email</th>
                                    @if(in_array(auth()->user()->role->value, ['admin','cae']))
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Facultad</th>
                                    @endif
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Carrera</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Semestre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Promedio</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Estado</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($estudiantes as $est)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 text-sm font-semibold text-gray-900 whitespace-nowrap">{{ $est->matricula }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm mr-3">
                                                    {{ substr($est->nombre_completo, 0, 1) }}
                                                </div>
                                                <div class="text-sm font-semibold text-gray-900">{{ $est->nombre_completo }}</div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">{{ $est->dni }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">{{ $est->email }}</td>
                                        @if(in_array(auth()->user()->role->value, ['admin','cae']))
                                            <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">{{ $est->facultad->nombre ?? '—' }}</td>
                                        @endif
                                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">{{ $est->carrera->nombre ?? '—' }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">{{ $est->semestre_actual ?? '—' }}</td>
                                        <td class="px-4 py-3 text-sm font-bold text-gray-900 whitespace-nowrap">
                                            <div class="flex items-center">
                                                {{ $est->promedio_semestre }}
                                                @if($est->promedio_semestre > 3.5)
                                                    <svg class="ml-1 w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                @elseif($est->promedio_semestre > 3.0)
                                                    <svg class="ml-1 w-3 h-3 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                @else
                                                    <svg class="ml-1 w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.342 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $est->estado == 'Activo' ? 'bg-green-100 text-green-900' : 
                                                   ($est->estado == 'Inactivo' ? 'bg-gray-100 text-gray-900' : 
                                                   ($est->estado == 'Retirado' ? 'bg-red-100 text-red-900' : 
                                                   'bg-blue-100 text-blue-900')) }}">
                                                {{ $est->estado }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('info.estudiantes.show', $est->id) }}" 
                                               class="inline-flex items-center px-3 py-1.5 text-xs bg-uts-green/10 text-uts-green hover:bg-uts-green/20 rounded-lg transition-colors duration-200 font-medium">
                                                Ver
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">

    <!-- jQuery + DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inicializar DataTable con opciones básicas
            $('#estudiantesTable').DataTable({
                responsive: true,
                paging: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                language: {
                    "decimal": "",
                    "emptyTable": "No hay datos disponibles",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ estudiantes",
                    "infoEmpty": "Mostrando 0 a 0 de 0 estudiantes",
                    "infoFiltered": "(filtrado de _MAX_ estudiantes totales)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Mostrar _MENU_ estudiantes",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "No se encontraron estudiantes coincidentes",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    },
                    "aria": {
                        "sortAscending": ": activar para ordenar ascendente",
                        "sortDescending": ": activar para ordenar descendente"
                    }
                },
                order: [[0, 'asc']],
                columnDefs: [
                    { orderable: false, targets: -1 } // Última columna (Acciones) no ordenable
                ],
                dom: '<"flex flex-col md:flex-row md:items-center justify-between mb-4"<"mb-2 md:mb-0"l><"mb-2 md:mb-0"f>>rt<"flex flex-col md:flex-row justify-between items-center mt-4"<"mb-2 md:mb-0"i><"mb-2 md:mb-0"p>>'
            });
            
            // Aplicar estilos personalizados a los elementos de DataTables
            $('.dataTables_length select').addClass('border-gray-300 rounded-md shadow-sm focus:border-uts-green focus:ring focus:ring-uts-green focus:ring-opacity-50 text-gray-900');
            $('.dataTables_filter input').addClass('border-gray-300 rounded-md shadow-sm focus:border-uts-green focus:ring focus:ring-uts-green focus:ring-opacity-50 text-gray-900');
            
            // Estilo para los botones de paginación
            $('.paginate_button').addClass('px-3 py-1 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 hover:text-gray-900');
            $('.paginate_button.current').addClass('bg-uts-green border-uts-green text-white hover:bg-uts-green hover:text-white');
        });
    </script>

    <!-- Estilos adicionales -->
    <style>
        /* Asegurar que la tabla tenga buen espaciado */
        #estudiantesTable {
            width: 100% !important;
        }
        
        /* Estilos para la tabla responsiva */
        .dataTables_wrapper .dataTables_filter {
            float: right;
        }
        
        .dataTables_wrapper .dataTables_length {
            float: left;
        }
        
        /* Ajustes para pantallas pequeñas */
        @media screen and (max-width: 768px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                float: none;
                text-align: left;
                margin-bottom: 1rem;
            }
            
            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                margin-top: 0.5rem;
            }
        }
    </style>
</x-app-layout>