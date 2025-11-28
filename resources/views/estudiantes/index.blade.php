<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">
                        Lista de Estudiantes
                    </h2>

                    <a href="{{ route('estudiantes.importar.json') }}"
                       class="bg-uts-green text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Importar desde JSON
                    </a>
                </div>

                {{-- Tabla de estudiantes --}}
                <div class="overflow-x-auto">
                    <table id="tablaEstudiantes" class="min-w-full text-sm text-left text-gray-700">
                        <thead class="border-b bg-gray-100">
                            <tr>
                                <th class="px-4 py-3">Código</th>
                                <th class="px-4 py-3">Nombre</th>
                                <th class="px-4 py-3">DNI</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Facultad</th>
                                <th class="px-4 py-3">Carrera</th>
                                <th class="px-4 py-3">Semestre</th>
                                <th class="px-4 py-3">Promedio</th>
                                <th class="px-4 py-3">Estado</th>
                                <th class="px-4 py-3 text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($estudiantes as $est)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $est->codigo_estudiante }}</td>
                                    <td class="px-4 py-2">{{ $est->nombre_completo }}</td>
                                    <td class="px-4 py-2">{{ $est->dni }}</td>
                                    <td class="px-4 py-2">{{ $est->email }}</td>
                                    <td class="px-4 py-2">{{ $est->facultad->nombre ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ $est->carrera->nombre ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ $est->semestre_actual ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ $est->promedio_general }}</td>
                                    <td class="px-4 py-2">
                                        <span class="
                                            px-2 py-1 rounded text-xs font-semibold
                                            @if($est->estado == 'Activo') bg-green-100 text-green-700
                                            @elseif($est->estado == 'Inactivo') bg-gray-200 text-gray-700
                                            @elseif($est->estado == 'Retirado') bg-red-100 text-red-700
                                            @else bg-blue-100 text-blue-700 @endif
                                        ">
                                            {{ $est->estado }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('estudiantes.show', $est->id) }}"
                                           class="text-blue-600 hover:text-blue-900 font-semibold">
                                            Ver
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- CDN DataTables --}}
    <link rel="stylesheet" 
        href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script 
        src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#tablaEstudiantes').DataTable({
                pageLength: 10,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
                }
            });
        });
    </script>
</x-app-layout>
