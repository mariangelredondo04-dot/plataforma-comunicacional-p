<x-app-layout>
    <style>
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>
    <div class="py-6 bg-slate-950 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row gap-6">
                
                @if(auth()->user()->role === 'Administrador' || auth()->user()->role === 'Coordinadora')
                <div class="md:w-1/3">
                    <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl sticky top-6">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="bg-blue-600/20 text-blue-400 p-2 rounded-xl">
                                <i class="fa-solid fa-calendar-plus"></i>
                            </div>
                            <h2 class="text-white font-bold">Agendar Evento</h2>
                        </div>

                        <form action="{{ route('calendar.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Título del Evento</label>
                                <input type="text" name="title" required class="w-full bg-slate-950 border-slate-800 rounded-xl text-white text-sm focus:ring-blue-600 focus:border-blue-600">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Fecha</label>
                                <input type="date" name="event_date" required class="w-full bg-slate-950 border-slate-800 rounded-xl text-white text-sm focus:ring-blue-600 focus:border-blue-600">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Categoría</label>
                                <select name="category" class="w-full bg-slate-950 border-slate-800 rounded-xl text-white text-sm">
                                    <option value="Academico">Académico</option>
                                    <option value="Administrativo">Administrativo</option>
                                    <option value="Civil">Civil / Efeméride</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-blue-600/20">
                                Guardar en Agenda
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <div class="flex-1">
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                        <div class="p-6 border-b border-slate-800 flex justify-between items-center">
                            <h3 class="text-white font-bold flex items-center">
                                <i class="fa-solid fa-calendar-days mr-2 text-blue-500"></i>
                                Eventos Próximos
                            </h3>
                            <span class="text-[10px] bg-slate-800 text-slate-400 px-3 py-1 rounded-full border border-slate-700 uppercase font-bold">
                                {{ date('F Y') }}
                            </span>
                        </div>

                        <div class="p-6 space-y-4">
                            @forelse($events as $event)
                                <div class="flex items-center p-4 bg-slate-950 border border-slate-800 rounded-2xl hover:border-blue-500/50 transition group">
                                    <div class="flex-shrink-0 w-14 h-14 bg-slate-900 border border-slate-800 rounded-xl flex flex-col items-center justify-center text-white mr-4 shadow-inner">
                                        <span class="text-xs font-bold text-blue-400 uppercase">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</span>
                                        <span class="text-lg font-black">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-white font-bold text-sm">{{ $event->title }}</h4>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md mt-1 inline-block
                                            {{ $event->category === 'Academico' ? 'bg-emerald-500/10 text-emerald-400' : '' }}
                                            {{ $event->category === 'Administrativo' ? 'bg-amber-500/10 text-amber-400' : '' }}
                                            {{ $event->category === 'Civil' ? 'bg-red-500/10 text-red-400' : '' }}">
                                            {{ $event->category }}
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <button class="text-slate-600 group-hover:text-blue-500 transition">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <i class="fa-regular fa-calendar-xmark text-4xl text-slate-700 mb-3"></i>
                                    <p class="text-slate-500 text-sm font-medium">No hay eventos programados para este mes.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>