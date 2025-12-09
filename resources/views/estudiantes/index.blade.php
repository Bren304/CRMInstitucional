<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <div class="flex justify-between items-end pt-20">
                    <div>
                        <h1 class="text-4xl font-bold text-black mb-2">
                            Registro de Estudiantes
                        </h1>
                        <p class="text-gray-600 text-sm font-medium">
                            Gestión centralizada de información académica
                        </p>
                    </div>
                </div>
                <div class="h-1 bg-gradient-to-r from-uts-green to-transparent mt-4 rounded-full w-20"></div>
            </div>

            {{-- Card Principal --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-uts-green">
                
                {{-- Tabla de estudiantes --}}
                <div class="overflow-x-auto">
                    <table id="tablaEstudiantes" class="w-full text-sm text-black text-left text-black">
                        <thead>
                            <tr class="bg-gradient-to-r from-uts-green to-emerald-600 text-black">
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Código</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">DNI</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Email</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Facultad</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Carrera</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Semestre</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Promedio</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @foreach ($estudiantes as $est)
                                <tr class="hover:bg-emerald-50 transition duration-200 border-l-4 border-transparent hover:border-uts-green">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $est->matricula }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $est->nombre_completo }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $est->dni }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $est->email }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $est->facultad->nombre ?? '—' }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $est->carrera->nombre ?? '—' }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $est->semestre_actual ?? '—' }}</td>
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $est->promedio_general }}</td>
                                    <td class="px-6 py-4">
                                        <span class="
                                            px-3 py-1 rounded-full text-xs font-bold inline-block
                                            @if($est->estado == 'Activo') bg-emerald-100 text-emerald-800
                                            @elseif($est->estado == 'Inactivo') bg-gray-100 text-gray-800
                                            @elseif($est->estado == 'Retirado') bg-red-100 text-red-800
                                            @else bg-blue-100 text-blue-800 @endif
                                        ">
                                            {{ $est->estado }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('estudiantes.show', $est->id) }}"
                                           class="inline-flex items-center justify-center bg-uts-green text-white px-4 py-2 rounded-lg hover:shadow-md hover:scale-105 transition duration-200 font-semibold text-xs">
                                            Ver
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer tabla --}}
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600">
                        Total de estudiantes: <span class="font-bold text-uts-green">{{ count($estudiantes) }}</span>
                    </p>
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
