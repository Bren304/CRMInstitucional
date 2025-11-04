<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CRM UTS</title>

    <!-- Fuentes y Tailwind -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,600,700" rel="stylesheet" />
    @vite('resources/css/app.css')
</head>

<body class="antialiased bg-gray-900 text-white min-h-screen flex flex-col">

    <!-- Barra superior -->
    <header class="flex justify-between items-center px-6 sm:px-8 lg:px-12 py-6 #2E2E2EFF  shadow-lg">
        <div class="flex items-center space-x-4">  
            <img src="https://www.uts.edu.co/sitio/wp-content/uploads/2019/10/favicon-1-1.png"
             alt="Logo" style="max-width: 10%; height: 10;"/>
            <h1 class="text-2xl sm:text-3xl font-bold text-green-400"> CRM</h1>
        </div>

        @if (Route::has('login'))
            <nav class="flex items-center space-x-6">
                @auth
                    <a href="{{ url('/dashboard') }}" 
                       class="text-green-400 hover:text-green-300 font-semibold transition-colors">
                       Panel
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-gray-300 hover:text-green-400 font-semibold transition-colors">
                       Iniciar sesión
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" 
                           class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                           Registrarse
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <!-- Contenido principal -->
    <main class="relative flex-1 flex flex-col items-center justify-center overflow-hidden py-12 px-6">

        <!-- Carrusel de fondo -->
         <div class="carrusel">
        <div class="absolute inset-0 w-full h-full overflow-hidden z-0">
            <div class="carousel w-full h-full">
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2025/10/9-TECNOLOGI%CC%81A-EN-MERCADEO-Y-GESTIO%CC%81N-COMERCIAL.jpg'); animation-delay: 0s;"></div>
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2025/10/11-TECNOLOGI%CC%81A-EN-GESTIO%CC%81N-EMPRESARIAL.jpg'); animation-delay: 6s;"></div>
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2025/10/33-INGENIERI%CC%81A-CIVIL.jpg'); animation-delay: 12s;"></div>
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2025/10/13-TECNOLOGI%CC%81A-EN-GESTIO%CC%81N-AGROINDUSTRIAL.jpg'); animation-delay: 12s;"></div>
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2025/10/15-INGENIERI%CC%81A-ELECTRO%CC%81NICA.jpg'); animation-delay: 12s;"></div>
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2019/10/ing-sistemas.jpg'); animation-delay: 12s;"></div>
                <div class="absolute inset-0 animate-fade bg-contain bg-center bg-no-repeat bg-gray-900"
                    style="background-image: url('https://www.uts.edu.co/sitio/wp-content/uploads/2025/10/1-TECNOLOGI%CC%81A-EN-ENTRENAMIENTO-DEPORTIVO.jpg'); animation-delay: 12s;"></div>            
            </div>    
            </div>
            <div class="absolute inset-0 bg-gray-900 bg-opacity-40"></div>
        </div>
        </div>
        <!-- Texto encima del carrusel -->
        <div class="carta">
        
        <div class="relative z-10 text-center px-6 max-w-4xl">
            <div class=" bg-opacity-70 backdrop-blur-sm rounded-2xl p-8 sm:p-10 lg:p-12 shadow-2xl">
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-green-400 mb-6 leading-tight">
                    Bienvenido al CRM UTS
                </h2>
                
                <p class="text-lg sm:text-xl lg:text-2xl text-gray-100 max-w-3xl mx-auto mb-10 leading-relaxed">
                    Sistema de gestión institucional de las Unidades Tecnológicas de Santander.
                    Administra estudiantes, preregistros y usuarios desde una sola plataforma.
                </p>

                <a href="{{ url('/dashboard') }}"
                   class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-4 rounded-lg shadow-xl hover:shadow-2xl transition-all transform hover:scale-105 text-lg">
                   Entrar al sistema
                </a>
            </div>
        </div>
        </div>
    </main>

    <!-- Pie de página -->
    <footer class="text-center text-sm py-6  mt-auto shadow-t-lg shadow-md -top-4 relative ">
        <p class="mb-1">© {{ date('Y') }} CRM UTS</p>
        <p class="mb-1">Desarrollado por Unidad de Sistemas</p>
    </footer>

    <!-- Animaciones -->
    <style>
        @keyframes fade {
            0% { opacity: 0; }
            10% { opacity: 1; }
            30% { opacity: 1; }
            40% { opacity: 0; }
            100% { opacity: 0; }
        }
        .animate-fade {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            animation: fade 18s infinite;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #2E2E2EFF ;
            color: #FFFFFFFF; 
        }

        .carta {
            height: auto;
            width: 800px;
            z-index: 1;
        }
        .carrusel {
            position: absolute;
            margin-top: 20px;
            width: 1600px;
            height: 630px;
        }
    </style>
</body>
</html>