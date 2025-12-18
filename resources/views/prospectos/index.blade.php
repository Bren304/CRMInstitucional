<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Prospectos') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Gestión de Prospectos</h1>
                    <p class="mt-2 text-sm text-gray-600">Administra y da seguimiento a los estudiantes interesados</p>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg shadow-sm">
                <div class="flex items-center p-4">
                    <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Total</p>
                        <p class="text-2xl font-bold text-gray-900" id="totalCount">{{ $prospectos->count() }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Confirmados</p>
                        <p class="text-2xl font-bold text-gray-900" id="confirmadosCount">{{ $prospectos->where('estado_seguimiento', 'Confirmado')->count() }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Después</p>
                        <p class="text-2xl font-bold text-gray-900" id="despuesCount">{{ $prospectos->where('estado_seguimiento', 'Después')->count() }}</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Cancelados</p>
                        <p class="text-2xl font-bold text-gray-900" id="canceladosCount">{{ $prospectos->where('estado_seguimiento', 'Cancelado')->count() }}</p>
                    </div>
                    <div class="bg-red-100 rounded-full p-3">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Listado de Prospectos</h2>
                        <p class="text-sm text-gray-600">Busque, filtre y ordene los prospectos</p>
                    </div>
                    <div class="flex items-center space-x-2">
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table id="prospectosTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                #
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Nombre Completo
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Correo Electrónico
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Teléfono
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Programa de Interés
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Estado
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Fecha Registro
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($prospectos as $prospecto)
                            <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $prospecto->id }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-uts-green rounded-full flex items-center justify-center">
                                            <span class="text-white font-semibold text-sm">
                                                {{ strtoupper(substr($prospecto->nombre_completo, 0, 2)) }}
                                            </span>
                                        </div>
                                        <div class="ml-3">
                                            <a href="{{ route('gestion.prospectos.show', $prospecto) }}"
                                                class="text-blue-600 hover:text-blue-800 font-semibold">
                                                    {{ $prospecto->nombre_completo }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $prospecto->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    @if($prospecto->telefono)
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            {{ $prospecto->telefono }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    @if($prospecto->carreras->count())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($prospecto->carreras as $carrera)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $carrera->nombre }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $estadoConfig = match($prospecto->estado_seguimiento) {
                                            'Confirmado' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                            'Después' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                            'Cancelado' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                            'Perdido' => ['bg' => 'bg-red-200', 'text' => 'text-gray-700', 'icon' => 'M6 18L18 6M6 6l12 12'],
                                            default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z']
                                        };
                                    @endphp
                                    <span class="inline-flex items-center {{ $estadoConfig['bg'] }} {{ $estadoConfig['text'] }} px-3 py-1 rounded-full text-xs font-semibold">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $estadoConfig['icon'] }}"/>
                                        </svg>
                                        {{ $prospecto->estado_seguimiento ?? 'Pendiente' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $prospecto->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex flex-col space-y-2">
                                        <!-- Cambiar estado -->
                                        <form method="POST" action="{{ route('gestion.prospectos.actualizarEstadoSeguimiento', $prospecto->id) }}" 
                                            class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="estado_seguimiento" 
                                                    class="text-xs border-gray-300 text-gray-700 rounded focus:ring-uts-green focus:border-uts-green shadow-sm w-full">
                                                <option value="">Cambiar estado...</option>
                                                <option value="Confirmado" {{ $prospecto->estado_seguimiento === 'Confirmado' ? 'selected' : '' }}>Confirmado</option>
                                                <option value="Después" {{ $prospecto->estado_seguimiento === 'Después' ? 'selected' : '' }}>Después</option>
                                                <option value="Cancelado" {{ $prospecto->estado_seguimiento === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                                                <option value="Perdido" {{ $prospecto->estado_seguimiento === 'Perdido' ? 'selected' : '' }}>Perdido</option>
                                            </select>

                                            <button type="submit"
                                                    class="inline-flex items-center bg-uts-green hover:bg-green-700 text-white text-xs font-semibold px-3 py-1.5 rounded shadow transition duration-200">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Guardar
                                            </button>
                                        </form>

                                        <!-- Botones de acción -->
                                        <div class="flex space-x-1">
                                            <a href="{{ route('gestion.prospectos.edit', $prospecto->id) }}"
                                            class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded shadow transition duration-200 flex-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 mr-1">
                                                    <path fill-rule="evenodd" d="M11.013 2.513a1.75 1.75 0 0 1 2.475 2.474L6.226 12.25a2.751 2.751 0 0 1-.892.596l-2.047.848a.75.75 0 0 1-.98-.98l.848-2.047a2.75 2.75 0 0 1 .596-.892l7.262-7.261Z" clip-rule="evenodd" />
                                                </svg>
                                                Editar
                                            </a>
                                            
                                            <form action="{{ route('gestion.prospectos.perdido', $prospecto->id) }}" method="POST" class="inline flex-1">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded shadow transition duration-200 w-full">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    Perdido
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.dataTables.min.css">

    <!-- jQuery + DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

    <script>
    $(document).ready(function() {
        // Inicializar DataTable
        const table = $('#prospectosTable').DataTable({
            responsive: true,
            paging: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
            language: {
                "decimal": "",
                "emptyTable": "No hay prospectos registrados",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ prospectos",
                "infoEmpty": "Mostrando 0 a 0 de 0 prospectos",
                "infoFiltered": "(filtrado de _MAX_ prospectos totales)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ prospectos",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "No se encontraron prospectos coincidentes",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            order: [[6, 'desc']], // Ordenar por fecha de registro descendente
            columnDefs: [
                { orderable: false, targets: [4, 7] }, // Columnas no ordenables
                { responsivePriority: 1, targets: [1, 7] }, // Nombre y Acciones - alta prioridad
                { responsivePriority: 2, targets: [2] }, // Email - media prioridad
                { responsivePriority: 3, targets: [0, 5] }, // ID y Estado - baja prioridad
                { 
                    targets: 6, // Fecha registro
                    render: function(data, type, row) {
                        if (type === 'sort') {
                            return data;
                        }
                        return data; // Ya viene formateada desde el backend
                    }
                }
            ],
            dom: '<"flex flex-col md:flex-row md:items-center justify-between mb-4"<"mb-2 md:mb-0"l><"mb-2 md:mb-0"f>>rt<"flex flex-col md:flex-row justify-between items-center mt-4"<"mb-2 md:mb-0"i><"mb-2 md:mb-0"p>>',
            initComplete: function() {
            // Cambiar colores de los controles
            $('.dataTables_length select').addClass('border-gray-300 rounded-md shadow-sm focus:border-uts-green focus:ring focus:ring-uts-green focus:ring-opacity-50 text-gray-900 text-sm');
            $('.dataTables_filter input').addClass('border-gray-300 rounded-md shadow-sm focus:border-uts-green focus:ring focus:ring-uts-green focus:ring-opacity-50 text-gray-900 text-sm');
            $('.dataTables_info').addClass('text-gray-900 text-sm');
            $('.dataTables_length select option').css('color', '#111827');
                
                // Actualizar contadores iniciales
                updateCounters();
            },
            drawCallback: function() {
                // Actualizar contadores cada vez que se dibuja la tabla
                updateCounters();
            }
        });

        // Función para actualizar los contadores
        function updateCounters() {
            const data = table.rows({ search: 'applied' }).data();
            let total = data.count();
            let confirmados = 0;
            let despues = 0;
            let cancelados = 0;
            let perdidos = 0;

            // Contar por estado
            data.each(function(row) {
                const estado = row[5]?.toLowerCase() || '';
                if (estado.includes('confirmado')) confirmados++;
                else if (estado.includes('después')) despues++;
                else if (estado.includes('cancelado')) cancelados++;
                else if (estado.includes('perdido')) perdidos++;
            });

            // Actualizar los elementos
            $('#totalCount').text(total);
            $('#confirmadosCount').text(confirmados);
            $('#despuesCount').text(despues);
            $('#canceladosCount').text(cancelados);
            
            // También puedes agregar contador para perdidos si quieres
            // $('#perdidosCount').text(perdidos);
        }

        // Filtro por estado
        $('#filterEstado').on('change', function() {
            const estado = $(this).val();
            
            if (estado) {
                table.column(5).search('^' + estado + '$', true, false).draw();
            } else {
                table.column(5).search('').draw();
            }
        });

        // Botón de exportar
        $('#exportBtn').on('click', function() {
            // Crear un DataTable temporal para exportación
            const exportTable = table.table().node();
            const dataTableExport = $(exportTable).DataTable();
            
            // Configurar botones de exportación
            const buttons = new $.fn.dataTable.Buttons(dataTableExport, {
                buttons: [
                    {
                        extend: 'excel',
                        text: 'Exportar a Excel',
                        className: 'bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded'
                    },
                    {
                        extend: 'pdf',
                        text: 'Exportar a PDF',
                        className: 'bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded'
                    },
                    {
                        extend: 'print',
                        text: 'Imprimir',
                        className: 'bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded'
                    }
                ]
            }).container().appendTo($('#exportButtons'));
            
            // Simular clic en el primer botón (Excel)
            $('.dt-button:first').click();
            
            // Limpiar los botones después de exportar
            setTimeout(() => {
                $('#exportButtons').empty();
            }, 1000);
        });

        // Crear contenedor para botones de exportación (oculto)
        if (!$('#exportButtons').length) {
            $('body').append('<div id="exportButtons" style="display: none;"></div>');
        }

        // Manejar el envío de formularios dentro de la tabla
        $(document).on('submit', 'form', function(e) {
            const form = $(this);
            const button = form.find('button[type="submit"]');
            
            // Mostrar indicador de carga
            button.prop('disabled', true).html('<svg class="animate-spin h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Guardando...');
        });

        // Actualizar la tabla cuando se cambia el estado
        $(document).on('ajaxComplete', function() {
            table.draw();
        });
    });
    </script>

    <!-- Estilos adicionales -->
    <style>
        /* Asegurar que la tabla tenga buen espaciado */
        #prospectosTable {
            width: 100% !important;
        }
        
        /* Estilos para la tabla responsiva */
        .dataTables_wrapper .dataTables_filter {
            float: right;
        }
        
        .dataTables_wrapper .dataTables_length {
            float: left;
        }
        
        /* Ajustes para los botones de paginación */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.375rem 0.75rem;
            margin-left: 0.125rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            color: #374151;
            background-color: white;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #00a86b;
            border-color: #00a86b;
            color: white;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #f3f4f6;
            border-color: #d1d5db;
            color: #111827;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background-color: #00a86b;
            border-color: #00a86b;
            color: white;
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
            
            /* Ocultar algunas columnas en móviles */
            #prospectosTable td:nth-child(3), /* Email */
            #prospectosTable th:nth-child(3),
            #prospectosTable td:nth-child(4), /* Teléfono */
            #prospectosTable th:nth-child(4),
            #prospectosTable td:nth-child(6), /* Fecha */
            #prospectosTable th:nth-child(6) {
                display: none;
            }
            
            /* Ajustar el contenedor de acciones */
            #prospectosTable td:nth-child(8) .flex {
                flex-direction: column;
            }
            
            #prospectosTable td:nth-child(8) .flex > * {
                margin-bottom: 0.5rem;
            }
            
            #prospectosTable td:nth-child(8) .flex .space-x-1 {
                justify-content: space-between;
            }
        }
        
        @media screen and (max-width: 640px) {
            /* Ocultar más columnas en pantallas muy pequeñas */
            #prospectosTable td:nth-child(5), /* Programa */
            #prospectosTable th:nth-child(5) {
                display: none;
            }
        }

        /* Estilos para mejorar la visibilidad de DataTables */
        .dataTables_wrapper {
            color: #111827 !important; /* Texto gris oscuro */
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #111827 !important; /* Texto gris oscuro */
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            color: #374151 !important; /* Texto gris medio */
            font-weight: 500;
        }

        .dataTables_wrapper .dataTables_length select {
            background-color: white !important;
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
            padding: 0.25rem 2rem 0.25rem 0.75rem !important;
            border-radius: 0.375rem !important;
            font-size: 0.875rem !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            background-color: white !important;
            color: #111827 !important;
            border: 1px solid #d1d5db !important;
            padding: 0.375rem 0.75rem !important;
            border-radius: 0.375rem !important;
            font-size: 0.875rem !important;
            width: 200px !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #00a86b !important;
            box-shadow: 0 0 0 3px rgba(0, 168, 107, 0.1) !important;
            outline: none !important;
        }

        .dataTables_wrapper .dataTables_info {
            color: #374151 !important;
            font-size: 0.875rem !important;
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
        }

        /* Estilos para el select de "Mostrar X prospectos" */
        .dataTables_wrapper .dataTables_length .dataTables_length {
            color: #111827 !important;
        }

        /* Estilos para las etiquetas */
        .dataTables_wrapper label {
            color: #374151 !important;
            font-weight: 500 !important;
        }

        /* Estilos para los números de paginación */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #374151 !important;
            font-weight: 500 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: #111827 !important;
            background-color: #f3f4f6 !important;
        }

        /* Asegurar que los placeholders sean visibles */
        .dataTables_wrapper .dataTables_filter input::placeholder {
            color: #9ca3af !important;
            opacity: 1 !important;
        }

        /* Estilos para el dropdown de "Mostrar X entradas" */
        select.dataTables_length {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
            background-position: right 0.5rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.5em 1.5em !important;
            padding-right: 2.5rem !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        /* Estilos específicos para el texto "Mostrando X a Y de Z prospectos" */
        .dataTables_wrapper .dataTables_info {
            color: #111827 !important;
            font-weight: 500 !important;
        }

        .dataTables_wrapper .dataTables_info span {
            color: #00a86b !important; /* Color UTS para resaltar números */
            font-weight: 700 !important;
        }

        /* Estilos para el texto de búsqueda */
        .dataTables_wrapper .dataTables_filter label {
            display: flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
        }

        .dataTables_wrapper .dataTables_filter label::before {
            content: "🔍" !important;
            font-size: 0.875rem !important;
        }

        /* Para pantallas pequeñas, ajustar tamaños */
        @media screen and (max-width: 768px) {
            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                max-width: 300px !important;
            }
            
            .dataTables_wrapper .dataTables_length select {
                width: auto !important;
                min-width: 120px !important;
            }
        }
    </style>
</x-app-layout>