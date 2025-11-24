<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="bg-uts-green rounded-lg p-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Envío de Correo Masivo</h1>
                    <p class="text-sm text-gray-600 mt-1">Envía mensajes a múltiples destinatarios de forma simultánea</p>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <form action="{{ route('mass_email.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="p-8 space-y-6">
                    <!-- Tipo de destinatario -->
                    <div class="bg-gradient-to-r from-gray-50 to-white border border-gray-200 rounded-xl p-6">
                        <div class="flex items-start gap-3">
                            <div class="bg-blue-100 rounded-lg p-2 mt-0.5">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <label for="destinatario_tipo" class="block text-sm font-semibold text-gray-900 mb-3">
                                    Selecciona el tipo de destinatario
                                </label>
                                <select name="destinatario_tipo" id="destinatario_tipo"
                                    class="w-full border-gray-300 text-gray-900 rounded-lg shadow-sm focus:ring-2 focus:ring-uts-green focus:border-uts-green transition p-3"
                                    required>
                                    <option value="usuarios">Usuarios registrados en el sistema</option>
                                    <option value="prospectos"0>Prospectos (estudiantes interesados)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros dinámicos para prospectos -->
                    <div id="filtros_prospectos" class="hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-6">
                            <div class="flex items-center gap-3 mb-5">
                                <div class="bg-blue-500 rounded-lg p-2">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                    </svg>
                                </div>
                                <h3 class="text-gray-900 text-lg font-bold">Filtros de segmentación</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="facultad" class="block text-sm font-semibold text-gray-900 mb-2">
                                        Facultad
                                    </label>
                                    <div class="relative">
                                        <select name="facultad" id="facultad"
                                            class="w-full text-gray-900 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-uts-green focus:border-uts-green transition p-3 appearance-none">
                                            <option value="">Todas las facultades</option>
                                            @foreach($facultades as $fac)
                                                <option value="{{ $fac->id }}">{{ $fac->nombre }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="programa_interes" class="block text-sm font-semibold text-gray-900 mb-2">
                                        Programa de interés
                                    </label>
                                    <div class="relative">
                                        <select name="programa_interes" id="programa_interes"
                                            class="w-full text-gray-900 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-uts-green focus:border-uts-green transition p-3 appearance-none">
                                            <option value="">Todos los programas</option>
                                            @foreach($programas as $prog)
                                                <option value="{{ $prog->SNIES }}" data-facultad="{{ $prog->facultad_id }}">
                                                    {{ $prog->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 bg-white border border-blue-200 rounded-lg p-3 flex items-start gap-2">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-gray-700">
                                    Usa estos filtros para segmentar tu audiencia. Si no seleccionas ningún filtro, el correo se enviará a todos los prospectos.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Asunto del correo -->
                    <div>
                        <label for="asunto" class="block text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            Asunto del correo
                        </label>
                        <input type="text" name="asunto" id="asunto"
                            class="w-full text-gray-900 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-uts-green focus:border-uts-green transition p-3"
                            placeholder="Ej: Información importante sobre tu proceso de admisión"
                            required>
                    </div>

                    <!-- Cuerpo del mensaje -->
                    <div>
                        <label for="cuerpo" class="block text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Mensaje
                        </label>
                        <textarea name="cuerpo" id="cuerpo" rows="8"
                            class="w-full text-gray-900 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-uts-green focus:border-uts-green transition p-3 resize-y"
                            placeholder="Escribe aquí el contenido de tu mensaje...&#10;&#10;Puedes incluir información detallada, enlaces y todo lo necesario para tus destinatarios."
                            required></textarea>
                        <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Asegúrate de revisar el contenido antes de enviar
                        </p>
                    </div>

                    <!-- Archivo adjunto -->
                    <div>
                        <label for="archivo" class="block text-sm font-semibold text-gray-900 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                            Archivo adjunto (opcional)
                        </label>
                        <div class="relative">
                            <input type="file" name="archivo" id="archivo"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-uts-green focus:border-uts-green transition p-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-uts-green file:text-white hover:file:bg-green-700 file:cursor-pointer">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Formatos soportados: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG (máx. 10MB)</p>
                    </div>

                    <!-- Alerta de destinatarios -->
                    <div id="alerta_destinatarios"
                        class="bg-gradient-to-r from-blue-50 to-blue-100 border-l-4 border-blue-500 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <div class="bg-blue-500 rounded-full p-2">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-900 mb-1">Alcance del envío</p>
                                <p class="text-sm text-blue-800">
                                    El correo se enviará a <strong class="font-bold">{{ \App\Models\User::count() }}</strong> usuarios registrados en el sistema.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer con botones -->
                <div class="bg-gray-50 px-8 py-5 border-t border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Envío seguro y encriptado</span>
                    </div>
                    
                    <div class="flex gap-3">
                        <a href="{{ url()->previous() }}"
                           class="inline-flex items-center bg-white hover:bg-gray-50 text-gray-700 font-semibold py-3 px-6 rounded-lg shadow border border-gray-300 transition duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancelar
                        </a>
                        <button type="submit"
                            class="inline-flex items-center bg-uts-green hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-lg shadow-md transition duration-200 transform hover:scale-105">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            Enviar correo masivo
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Información adicional -->
        <div class="mt-6 bg-amber-50 border border-amber-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-amber-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <h4 class="text-sm font-semibold text-amber-900 mb-1">Importante</h4>
                    <p class="text-sm text-amber-800">
                        Verifica cuidadosamente el contenido del mensaje antes de enviarlo. Una vez enviado, no podrás cancelar o modificar el correo.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tipoSelect = document.getElementById('destinatario_tipo');
        const filtros = document.getElementById('filtros_prospectos');
        const alerta = document.getElementById('alerta_destinatarios');

        tipoSelect.addEventListener('change', () => {
            if (tipoSelect.value === 'prospectos') {
                filtros.classList.remove('hidden');
                alerta.innerHTML = `
                    <div class="flex items-start gap-3">
                        <div class="bg-blue-500 rounded-full p-2">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-blue-900 mb-1">Alcance del envío</p>
                            <p class="text-sm text-blue-800">
                                El correo se enviará a los <strong class="font-bold">prospectos que coincidan con los filtros seleccionados</strong>.
                            </p>
                        </div>
                    </div>
                `;
            } else {
                filtros.classList.add('hidden');
                alerta.innerHTML = `
                    <div class="flex items-start gap-3">
                        <div class="bg-blue-500 rounded-full p-2">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-blue-900 mb-1">Alcance del envío</p>
                            <p class="text-sm text-blue-800">
                                El correo se enviará a <strong class="font-bold">{{ \App\Models\User::count() }}</strong> usuarios registrados en el sistema.
                            </p>
                        </div>
                    </div>
                `;
            }
        });

        const selectFacultad = document.getElementById('facultad');
        const selectPrograma = document.getElementById('programa_interes');

        selectFacultad.addEventListener('change', () => {
            const facultadId = selectFacultad.value;

            if (!facultadId) {
                Array.from(selectPrograma.options).forEach(opt => opt.hidden = false);
                return;
            }

            Array.from(selectPrograma.options).forEach(opt => {
                if (!opt.value) {
                    opt.hidden = false;
                } else {
                    const facId = opt.getAttribute('data-facultad');
                    opt.hidden = facId !== facultadId;
                }
            });

            selectPrograma.value = '';
        });
    </script>
</x-app-layout>