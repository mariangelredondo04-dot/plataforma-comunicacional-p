<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                
                <div class="flex items-center space-x-3 mb-6">
                    <span class="bg-slate-100 text-slate-700 p-2 rounded-xl text-xl">
                        <i class="fa-solid fa-list-check"></i>
                    </span>
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-800">Bitácora de Seguridad del Sistema</h2>
                        <p class="text-xs text-gray-500">Historial estricto de acciones y movimientos realizados en la plataforma.</p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 font-bold text-xs uppercase border-b border-gray-200">
                                <th class="p-4">Fecha / Hora</th>
                                <th class="p-4">Usuario</th>
                                <th class="p-4">Rol</th>
                                <th class="p-4">Acción</th>
                                <th class="p-4">Descripción / Detalles</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @if($logs->isEmpty())
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-400 font-medium">
                                        No se han registrado operaciones en la bitácora todavía.
                                    </td>
                                </tr>
                            @else
                                @foreach($logs as $log)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="p-4 font-mono text-xs text-gray-500 whitespace-nowrap">
                                            {{ $log->created_at->format('d/m/Y h:i:A') }}
                                        </td>
                                        <td class="p-4 font-bold text-slate-900">{{ $log->user_name }}</td>
                                        <td class="p-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold 
                                                {{ $log->user_role === 'Administrador' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}
                                                {{ $log->user_role === 'Coordinadora' ? 'bg-purple-50 text-purple-700 border border-purple-100' : '' }}
                                                {{ $log->user_role === 'Docente' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}">
                                                {{ $log->user_role }}
                                            </span>
                                        </td>
                                        <td class="p-4 font-medium text-blue-900">{{ $log->action }}</td>
                                        <td class="p-4 text-xs text-gray-600 max-w-xs truncate" title="{{ $log->description }}">
                                            {{ $log->description }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>