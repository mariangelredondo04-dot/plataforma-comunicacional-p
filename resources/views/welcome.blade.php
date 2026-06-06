<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenido | Plataforma Institucional</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="antialiased bg-gradient-to-b from-blue-800 to-blue-950 min-h-screen flex flex-col items-center justify-center text-white px-4">

    <div class="fixed top-0 right-0 p-6 text-right z-10">
        <a href="{{ route('register') }}" class="font-semibold text-blue-200 hover:text-white transition focus:outline focus:outline-2 focus:rounded-sm focus:outline-blue-500">
            ¿No tienes cuenta? Registrate aquí
        </a>
    </div>

    <div class="max-w-xl w-full text-center">
        <div class="mb-8 flex justify-center">
            <div class="bg-blue-600/50 p-6 rounded-3xl border-2 border-blue-400 shadow-2xl backdrop-blur-sm">
                <i class="fa-solid fa-shield-check text-5xl text-white"></i>
            </div>
        </div>

        <h1 class="text-2xl md:text-3xl font-bold leading-tight mb-4">
            Plataforma Web para la Comunicación entre Departamentos de la E.T. Prof. José Ricardo Guillén Suárez
        </h1>
        
        <p class="text-blue-200 text-lg mb-12">Seleccione su rol para ingresar</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            <a href="{{ route('login') }}" class="group flex flex-col items-center justify-center p-6 border-2 border-blue-400/30 rounded-2xl bg-blue-900/20 backdrop-blur-md hover:bg-blue-600/40 hover:border-blue-300 transition-all duration-300 shadow-lg">
                <div class="mb-4 text-3xl text-blue-300 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="font-medium text-sm">Administrador</span>
            </a>

            <a href="{{ route('login') }}" class="group flex flex-col items-center justify-center p-6 border-2 border-blue-400/30 rounded-2xl bg-blue-900/20 backdrop-blur-md hover:bg-blue-600/40 hover:border-blue-300 transition-all duration-300 shadow-lg">
                <div class="mb-4 text-3xl text-blue-300 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <span class="font-medium text-sm">Coordinadora</span>
            </a>

            <a href="{{ route('login') }}" class="group flex flex-col items-center justify-center p-6 border-2 border-blue-400/30 rounded-2xl bg-blue-900/20 backdrop-blur-md hover:bg-blue-600/40 hover:border-blue-300 transition-all duration-300 shadow-lg">
                <div class="mb-4 text-3xl text-blue-300 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <span class="font-medium text-sm">Docente</span>
            </a>

        </div>
    </div>

    <div class="mt-16 text-blue-400/60 text-xs">
        &copy; {{ date('Y') }} E.T. Prof. José Ricardo Guillén Suárez - Todos los derechos reservados.
    </div>

</body>
</html>