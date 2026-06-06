<nav class="bg-gradient-to-r from-blue-900 via-indigo-950 to-blue-900 border-b border-blue-800 shadow-lg px-4 py-1">
    <div class="max-w-7xl mx-auto flex justify-between h-16 items-center">
        
        <div class="flex items-center space-x-3">
            <div class="h-9 w-9 bg-white/10 rounded-xl flex items-center justify-center border border-white/20 text-xl">
                🛡️
            </div>
            <div>
                <span class="block text-white font-extrabold text-sm tracking-wide uppercase">E.T. P.J.R.G.S.</span>
                <span class="block text-blue-300 text-[10px] font-medium tracking-tight">Plataforma Comunicacional Interdepartamental</span>
            </div>
        </div>

        <div class="hidden md:flex items-center space-x-1">
    
    <a href="{{ route('dashboard') }}" class="text-blue-100 hover:text-white hover:bg-white/10 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition">
        <i class="fa-solid fa-chart-pie mr-1.5 opacity-70"></i> Inicio
    </a>

    <a href="{{ route('chat.index') }}" class="text-blue-100 hover:text-white hover:bg-white/10 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition">
        <i class="fa-solid fa-comments mr-1.5 opacity-70"></i> Chat
    </a>

    <a href="{{ route('calendar.index') }}" class="text-blue-100 hover:text-white hover:bg-white/10 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition">
        <i class="fa-solid fa-calendar-days mr-1.5 opacity-70"></i> Calendario
    </a>

    <a href="{{ route('documents.index') }}" class="text-blue-100 hover:text-white hover:bg-white/10 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition">
        <i class="fa-solid fa-folder-open mr-1.5 opacity-70"></i> Documentos
    </a>

    <a href="{{ route('announcements.index') }}" class="text-blue-100 hover:text-white hover:bg-white/10 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition">
        <i class="fa-solid fa-bullhorn mr-1.5 opacity-70"></i> Comunicados
    </a>

    @if(auth()->user()->role === 'Administrador')
        <a href="{{ route('logs.index') }}" class="text-red-200 border-red-500/30 bg-red-950/30 hover:text-white hover:bg-red-500/20 px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition">
            <i class="fa-solid fa-shield-halved mr-1.5 opacity-80"></i> Bitácora
        </a>
    @endif

</div>
        <div class="flex items-center space-x-4">
            <div class="text-right hidden sm:block">
                <span class="block text-white font-bold text-xs">{{ auth()->user()->name }}</span>
                <span class="inline-block px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-widest rounded-md bg-blue-500 text-white shadow-sm">
                    {{ auth()->user()->role ?? 'Docente' }}
                </span>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-blue-300 hover:text-red-400 p-2 rounded-xl hover:bg-white/5 transition" title="Cerrar Sesión">
                    <i class="fa-solid fa-power-off text-base"></i>
                </button>
            </form>
        </div>

    </div>
</nav>