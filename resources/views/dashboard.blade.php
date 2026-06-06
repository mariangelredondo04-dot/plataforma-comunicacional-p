<x-app-layout>
    <div class="py-12 min-h-screen bg-cover bg-center bg-no-repeat relative" style="background-image: url('{{ asset('images/fondo.jpg') }}');">
        <div class="absolute inset-0 bg-blue-900/10 backdrop-blur-[2px]"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 relative z-10">
            <div class="bg-white/90 backdrop-blur overflow-hidden shadow-xl sm:rounded-lg border border-blue-100 p-8">
                <div class="text-center md:text-left">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-blue-950 mb-2">
                        ¡Bienvenido a la Plataforma Web Comunicacional!
                    </h2>
                    <p class="text-gray-700 text-sm md:text-base max-w-2xl">
                        **E.T. Prof. José Ricardo Guillén Suárez**.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative z-10">
                <div class="bg-blue-800/95 text-white p-6 rounded-lg shadow-lg">
                    <h4 class="font-bold text-lg mb-1">💬 Chat Activo</h4>
                    <p class="text-xs text-blue-200 mb-3">Canal directo para el personal docente y administrativo.</p>
                    <a href="{{ route('chat.index') }}" class="text-xs bg-white text-blue-900 font-bold px-3 py-1.5 rounded hover:bg-blue-50 transition inline-block">Entrar al Chat</a>
                </div>
                
                <div class="bg-indigo-900/95 text-white p-6 rounded-lg shadow-lg">
                    <h4 class="font-bold text-lg mb-1">📁 Documentos</h4>
                    <p class="text-xs text-indigo-200 mb-3">Repositorio digital de planificaciones y actas.</p>
                    <a href="{{ route('documents.index') }}" class="text-xs bg-white text-indigo-950 font-bold px-3 py-1.5 rounded hover:bg-indigo-50 transition inline-block">Ver Repositorio</a>
                </div>

                <div class="bg-slate-800/95 text-white p-6 rounded-lg shadow-lg">
                    <h4 class="font-bold text-lg mb-1">🔔 Estado del Sistema</h4>
                    <p class="text-xs text-slate-300">Conexión con MySQL: <span class="text-green-400 font-bold">● En Línea</span></p>
                    <p class="text-xs text-slate-300 mt-1">Tu Rol: <span class="text-yellow-400 font-bold">{{ auth()->user()->role }}</span></p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>