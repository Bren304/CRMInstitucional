<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Prospectos') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-700">Gestión de Prospectos</h1>

            <a href="{{ url('/') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-black px-4 py-2 rounded-lg shadow-md transition-all">
               ← Volver al inicio
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Correo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teléfono</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Programa</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acción</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($prospectos as $prospecto)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $prospecto->nombre_completo }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $prospecto->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $prospecto->telefono ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $prospecto->programa_interes ?? '—' }}</td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $color = match($prospecto->estado) {
                                        'Confirmado' => 'bg-green-100 text-green-800',
                                        'Después' => 'bg-yellow-100 text-yellow-800',
                                        'Cancelado' => 'bg-red-100 text-red-800',
                                        'Perdido' => 'bg-gray-200 text-gray-700',
                                        default => 'bg-gray-100 text-gray-600'
                                    };
                                @endphp
                                <span class="{{ $color }} px-2 py-1 rounded text-xs font-semibold">
                                    {{ $prospecto->estado ?? 'Pendiente' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('admin.prospectos.actualizarEstado', $prospecto->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="estado" 
                                            class="border-gray-300 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Seleccionar...</option>
                                        <option value="Confirmado" {{ $prospecto->estado === 'Confirmado' ? 'selected' : '' }}>Confirmado</option>
                                        <option value="Después" {{ $prospecto->estado === 'Después' ? 'selected' : '' }}>Después</option>
                                        <option value="Cancelado" {{ $prospecto->estado === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                                        <option value="Perdido" {{ $prospecto->estado === 'Perdido' ? 'selected' : '' }}>Perdido</option>
                                    </select>
                                    <button type="submit" 
                                            class="ml-2 bg-blue-600 hover:bg-blue-700 text-black text-sm font-semibold px-3 py-1 rounded-md shadow-md">
                                        Guardar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                No hay prospectos registrados aún.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $prospectos->links() }}
        </div>
    </div>
</x-app-layout>
