<x-app-layout>
    <div class="min-h-screen flex flex-col bg-gradient-to-br from-gray-50 via-white to-gray-100">
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-12">
            <div class="max-w-7xl mx-auto">

                <!-- Header -->
                <header class="text-center mb-16 mt-14">
                    <h1 class="text-4xl font-bold text-gray-900 tracking-tight">
                        Panel de Control
                    </h1>
                    <p class="mt-4 text-gray-600 max-w-xl mx-auto">
                        Bienvenido al <span class="text-uts-green font-semibold">CRM UTS</span>. 
                        Conéctate con interesados, estudiantes y egresados.
                    </p>
                </header>

                <!-- Botón Principal -->
                <div class="flex justify-center mb-16">
                    <a href="{{ url('interesados/create') }}"
                       class="group inline-flex items-center px-10 py-4 rounded-xl bg-uts-green text-white font-semibold shadow-lg hover:shadow-2xl hover:bg-green-700 transition-all duration-300 hover:-translate-y-1">
                        <svg class="w-6 h-6 mr-3 group-hover:rotate-90 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Crear Nuevo Interesado
                    </a>
                </div>

                <!-- Tarjetas estadísticas -->
                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-10">

                    <!-- Componente Tarjeta -->
                    @php
                        $cards = [
                            [
                                'title' => 'Total estudiantes',
                                'value' => $totalEstudiantes ?? 0,
                                'color' => 'blue',
                                'badge' => 'Pendientes',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                                'footer_icon_color' => 'text-blue-500',
                                'footer_text' => 'En seguimiento'
                            ],
                            [
                                'title' => 'Estudiantes en riesgo',
                                'value' => $estudiantesEnPeligro ?? 0,
                                'color' => 'red',
                                'badge' => 'Activos',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />',
                                'footer_icon_color' => 'text-red-500',
                                'footer_text' => 'Deserción alta'
                            ],
                            [
                                'title' => 'Estudiantes en alerta',
                                'value' => $estudiantesEnAlerta ?? 0,
                                'color' => 'yellow',
                                'badge' => 'Pasivos',
                                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.182 16.318A4.486 4.486 0 0 0 12.016 15a4.486 4.486 0 0 0-3.198 1.318M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />',
                                'footer_icon_color' => 'text-yellow-500',
                                'footer_text' => 'Deserción media'  
                            ]
                        ];
                    @endphp

                    @foreach($cards as $card)
                        <div class="group relative bg-white/80 backdrop-blur-lg border border-gray-200 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">

                            <!-- Glow decorativo -->
                            <div class="absolute top-0 right-0 w-40 h-40 bg-{{ $card['color'] }}-100/50 rounded-full -mr-20 -mt-20 opacity-50 group-hover:scale-150 transition-transform duration-500"></div>

                            <div class="relative z-10">
                                <!-- Header -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="p-3 rounded-xl bg-{{ $card['color'] }}-100 group-hover:scale-110 transition-transform">
                                        <svg class="w-9 h-9 text-{{ $card['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            {!! $card['icon'] !!}
                                        </svg>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-{{ $card['color'] }}-100 text-{{ $card['color'] }}-800">
                                        {{ $card['badge'] }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-medium text-gray-700 mb-1">{{ $card['title'] }}</h3>
                                <p class="text-5xl font-bold text-gray-900">{{ $card['value'] }}</p>

                                <div class="flex items-center text-sm text-gray-500 mt-2">
                                    <svg class="w-4 h-4 mr-1 {{ $card['footer_icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $card['footer_text'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-16">
            <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col sm:flex-row justify-between items-center text-gray-600">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-uts-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
                    </svg>
                    © {{ date('Y') }} <strong class="font-semibold">CRM UTS</strong>
                </div>

                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-uts-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16"/>
                    </svg>
                    Programa de <strong class="font-semibold">Sistemas</strong>
                </div>
            </div>
        </footer>
    </div>
</x-app-layout>
