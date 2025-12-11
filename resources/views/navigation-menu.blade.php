<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM- Sidebar Navigation</title>

    <!-- Carga Tailwind CSS desde CDN para usar utilidades de diseño responsivo -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* 
           Definición de estilos personalizados para la barra lateral (sidebar)
           Por defecto, se encuentra oculta (desplazada hacia la izquierda con transform)
        */
        .sidebar {
            transition: transform 0.3s ease-in-out; /* animación suave al abrir/cerrar */
            transform: translateX(-100%); /* oculta el sidebar fuera de la pantalla */
        }

        /* 
           Clase que se aplica dinámicamente cuando el usuario abre el menú
           Devuelve el sidebar a su posición visible
        */
        .sidebar-open {
            transform: translateX(0);
        }
    </style>
</head>

<body class="bg-gray-100">
    <!-- 
        Contenedor principal del layout.
        Livewire requiere un único elemento raíz, por eso todo está dentro de un solo <div>.
    -->
    <div>
        <header class="bg-white text-black shadow-md fixed top-0 left-0 right-0 z-50">
            <div class="px-6 py-4 flex justify-between items-center">
                
                <!-- Sección izquierda: botón hamburguesa + logo + título -->
                <div class="flex items-center space-x-3">
                    <!-- Botón que abre/cierra el menú lateral -->
                    <button id="menu-toggle" 
                            class="text-gray-300 hover:text-uts-green focus:outline-none mr-2 z-50">
                        <!-- Ícono de menú hamburguesa -->
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <!-- Logo institucional -->
                    <!--
                    <img src="https://www.uts.edu.co/sitio/wp-content/uploads/2019/10/favicon-1-1.png" 
                         alt="Logo" class="w-10 h-10"/>
                    -->
                    
                    <!-- Título del sistema -->
                    <h1 class="text-2xl font-bold text-uts-green">
                        <a href="{{ route('dashboard') }}">
                            CRM
                        </a>
                    </h1>
                </div>

                <!-- Sección derecha: nombre de usuario y botón de cerrar sesión -->
                <div class="flex items-center space-x-4">
                    <!-- Muestra el nombre del usuario autenticado -->

                    <x-slot name="content">
                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('Manage Account') }}
                        </div>
                    </x-slot>

                    <x-dropdown-link href="{{ route('profile.show') }}">
                        <span class="text-gray-400 text-sm hidden sm:block">
                            Hola, {{ Auth::user()->name }}
                        </span>
                    </x-dropdown-link>


                    <!-- Formulario de cierre de sesión -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="bg-uts-green text-white px-4 hover:text-gray-500 py-2 rounded-md text-sm transition duration-200 font-medium">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- CAPA OSCURA DE FONDO (overlay) QUE APARECE CON EL MENÚ -->
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

        <!-- BARRA LATERAL (SIDEBAR) -->
        <aside id="sidebar" 
               class="sidebar fixed top-0 left-0 h-full w-64 bg-gray-100 shadow-lg z-50 pt-20">
            
            <!-- Menú de navegación dentro del sidebar -->
            <nav class="flex flex-col p-6 space-y-2">
                <!-- Enlace: Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="font-medium">Inicio</span>
                </a>
                
                @if(auth()->user()->role->value != 'cae')
                <!-- Enlace: Interesados -->
                <a href="{{ url('interesados/create') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium">Interesados</span>
                </a>
                @endif

                @if(auth()->user()->role->value != 'cae')
                <!-- Enlace: Prospectos -->
                <a href="{{ url('gestion/prospectos') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="font-medium">Prospectos</span>
                </a>
                @endif

                <a href="{{ url('info/estudiantes') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    <span class="font-medium">Estudiantes</span>
                </a>

                @if(auth()->user()->role->value === 'admin')
                <a href="{{ url('admin/usuarios') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                    </svg>
                    <span class="font-medium">Usuarios</span>
                </a>
                @endif
                
                @if(auth()->user()->role->value === 'admin')
                <a href="{{ url('carreras') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-medium">Carreras</span>
                </a>
                @endif

                <a href="{{ url('/mass-email') }}" 
                   class="flex items-center space-x-3 text-uts-green hover:text-white hover:bg-uts-green px-4 py-3 rounded-lg transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"></path>
                    </svg>
                    <span class="font-medium">Correos</span>
                </a>
            </nav>
        </aside>
    </div>

    <!-- ========================== -->
    <!-- SCRIPT PRINCIPAL DE CONTROL -->
    <!-- ========================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Referencias a los elementos interactivos
            const menuToggle = document.getElementById('menu-toggle'); // Botón hamburguesa
            const sidebar = document.getElementById('sidebar'); // Barra lateral
            const overlay = document.getElementById('overlay'); // Capa oscura de fondo
            
            // Función que alterna la visibilidad del sidebar y el overlay
            function toggleSidebar() {
                sidebar.classList.toggle('sidebar-open');
                overlay.classList.toggle('hidden');
            }
            
            // Abre/cierra el menú al hacer clic en el botón hamburguesa
            menuToggle.addEventListener('click', toggleSidebar);

            // Cierra el menú si se hace clic fuera del sidebar (sobre el overlay)
            overlay.addEventListener('click', toggleSidebar);

            // Cierra el menú automáticamente al hacer clic en cualquier enlace del sidebar
            const sidebarLinks = sidebar.querySelectorAll('a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', () => {
                    toggleSidebar();
                });
            });
        });
    </script>
</body>
</html>
