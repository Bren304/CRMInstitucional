<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Preregistros') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-700">Preregistros</h1>

            <form method="POST" action="{{ route('admin.preregistros.enviar') }}">
                @csrf
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-black font-semibold px-4 py-2 rounded-lg shadow-md">
                    Enviar correos de confirmación
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Programa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Confirmado</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($preregistros as $preregistro)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $preregistro->nombre_completo }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $preregistro->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $preregistro->programa_interes ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if ($preregistro->confirmado)
                                    <span
                                        class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Confirmado</span>
                                @else
                                    <span
                                        class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pendiente</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 text-right">
                                {{ $preregistro->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-6 py-4 text-center text-gray-500">No hay prerregistros todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $preregistros->links() }}
        </div>
    </div>
</x-app-layout>
