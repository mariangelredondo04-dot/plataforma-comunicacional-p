<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1">
                    @if(auth()->user()->role === 'Administrador' || auth()->user()->role === 'Coordinadora')
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-blue-100 sticky top-6">
                            <div class="flex items-center space-x-2 mb-6">
                                <span class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </span>
                                <h3 class="font-bold text-gray-800 text-lg">Nuevo Comunicado</h3>
                            </div>

                            <form action="{{ route('announcements.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Asunto / Título</label>
                                    <input type="text" name="title" required class="w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Ej: Suspensión de actividades">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Contenido del Mensaje</label>
                                    <textarea name="content" rows="5" required class="w-full border-gray-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Escriba el anuncio aquí..."></textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-200 flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-paper-plane text-xs"></i>
                                    <span>Publicar Ahora</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="bg-gradient-to-br from-blue-800 to-indigo-900 p-6 rounded-2xl shadow-xl text-white">
                            <h3 class="font-bold text-lg mb-2">Tablón de Anuncios</h3>
                            <p class="text-blue-100 text-sm leading-relaxed">
                                Aquí podrás visualizar todas las circulares y notificaciones oficiales emitidas por la dirección de la institución.
                            </p>
                            <div class="mt-4 pt-4 border-t border-blue-700/50 flex items-center text-xs text-blue-300">
                                <i class="fa-solid fa-circle-info mr-2"></i>
                                Solo personal directivo puede publicar.
                            </div>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <h2 class="text-xl font-extrabold text-slate-800 flex items-center">
                        <span class="mr-2">📢</span> Comunicados Recientes
                    </h2>

                    @if($announcements->isEmpty())
                        <div class="bg-white p-12 rounded-2xl border-2 border-dashed border-gray-200 text-center">
                            <div class="text-gray-400 text-5xl mb-4">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                            <p class="text-gray-500 font-medium">No hay comunicados oficiales publicados todavía.</p>
                        </div>
                    @else
                        @foreach($announcements as $announcement)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-lg font-bold text-blue-900 leading-tight">{{ $announcement->title }}</h3>
                                            <p class="text-xs text-gray-400 mt-1 flex items-center">
                                                <i class="fa-regular fa-clock mr-1"></i>
                                                {{ $announcement->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        <span class="bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-wider">
                                            Oficial
                                        </span>
                                    </div>
                                    
                                    <div class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">
                                        {{ $announcement->content }}
                                    </div>
                                </div>
                                <div class="bg-slate-50 px-6 py-3 border-t border-gray-50 flex justify-between items-center">
                                    <div class="flex items-center space-x-2">
                                        <div class="h-6 w-6 rounded-full bg-blue-600 flex items-center justify-center text-[10px] text-white font-bold">
                                            {{ substr($announcement->author, 0, 1) }}
                                        </div>
                                        <span class="text-xs font-bold text-gray-600">{{ $announcement->author }}</span>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-800 text-xs font-bold flex items-center">
                                        <i class="fa-solid fa-share-nodes mr-1"></i> Compartir
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>