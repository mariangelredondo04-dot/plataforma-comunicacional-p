<x-app-layout>
    <div class="py-6 bg-slate-950 min-h-screen flex flex-col justify-between">
        <div class="max-w-3xl w-full mx-auto sm:px-6 lg:px-8 flex-1 flex flex-col">
            
            <div class="bg-slate-900/80 backdrop-blur-md p-4 rounded-t-2xl border border-slate-800 flex justify-between items-center shadow-lg">
                <div class="flex items-center space-x-3">
                    <div class="text-blue-400 text-xl bg-blue-950/50 p-2 rounded-xl border border-blue-900/50">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-white tracking-wide">Chat en Tiempo Real</h2>
                        <span class="text-[10px] text-slate-400 block font-medium">Canal institucional interdepartamental</span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="bg-blue-500/10 text-blue-400 text-[10px] font-bold px-2.5 py-1 rounded-full border border-blue-500/20 uppercase tracking-wider">
                        {{ count($messages ?? []) }} mensajes
                    </span>
                </div>
            </div>

            <div class="flex-1 bg-gradient-to-b from-slate-900 to-slate-950 p-6 border-x border-b border-slate-800 rounded-b-2xl shadow-inner overflow-y-auto space-y-6 min-h-[450px] max-h-[600px]">
                
                @if(empty($messages))
                    <div class="flex flex-col items-center justify-center h-full text-center py-12">
                        <div class="text-slate-600 text-4xl mb-3">
                            <i class="fa-regular fa-message animate-pulse"></i>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">La sala está limpia.</p>
                    </div>
                @else
                    @foreach($messages as $message)
                        @php
                            // Verificamos si el mensaje es del usuario logueado actualmente
                            $isMe = $message->user_id === auth()->id();
                        @endphp

                        <div class="flex items-end space-x-3 {{ $isMe ? 'justify-end space-x-reverse' : 'justify-start' }} animate-fade-in">
                            
                            <div class="relative flex-shrink-0">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br {{ $isMe ? 'from-blue-500 to-indigo-600 shadow-blue-500/20' : 'from-slate-700 to-slate-800 shadow-black/40' }} flex items-center justify-center text-white text-xs font-bold shadow-md border border-slate-700">
                                    {{ substr($message->user_name ?? 'U', 0, 1) }}
                                </div>
                                <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-slate-900"></span>
                            </div>

                            <div class="max-w-[70%] flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                                
                                <span class="text-[10px] text-slate-400 mb-1 px-1 font-medium">
                                    {{ $message->user->role ?? 'Docente' }} • {{ $message->created_at->format('H:i') }}

                                <div class="p-3.5 rounded-2xl text-sm leading-relaxed shadow-md
                                    {{ $isMe 
                                        ? 'bg-blue-600 text-white rounded-br-none font-medium' 
                                        : 'bg-slate-800 text-slate-100 rounded-bl-none border border-slate-700/60' 
                                    }}">
                                    {{ $message->body }}
                                </div>
                            </div>

                        </div>
                    @endforeach
                @endif

            </div>

            <div class="mt-4 bg-slate-900 p-3 rounded-2xl border border-slate-800 shadow-xl">
                <form action="{{ route('chat.store') }}" method="POST" class="flex items-center space-x-3">
                    @csrf
                    <div class="relative flex-1">
                        <input type="text" name="body" required autocomplete="off"
                            class="w-full bg-slate-950 border-slate-800 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-white text-sm px-4 py-3 placeholder-slate-500 transition shadow-inner" 
                            placeholder="Escribe un mensaje...">
                    </div>
                    
                    <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-500 text-white p-3 rounded-xl transition duration-200 shadow-lg shadow-blue-600/20 flex items-center justify-center transform active:scale-95">
                        <i class="fa-solid fa-paper-plane text-sm"></i>
                        enviar
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>