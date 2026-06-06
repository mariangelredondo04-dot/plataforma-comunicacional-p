<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(auth()->user()->role === 'Administrador' || auth()->user()->role === 'Coordinadora')
                <div class="bg-white p-6 overflow-hidden shadow-sm sm:rounded-lg border border-blue-100">
                    <h3 class="text-lg font-bold text-blue-900 mb-4">📁 Subir Nuevo Documento</h3>
                    
                    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nombre o Título del Documento</label>
                            <input type="text" name="title" placeholder="Ej: Planificación de Mayo" class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Seleccionar Archivo</label>
                            <input type="file" name="file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                        </div>
                        <div>
                            <button type="submit" class="w-full bg-blue-800 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md text-sm transition shadow">
                                Subir al Sistema
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="bg-white p-6 overflow-hidden shadow-sm sm:rounded-lg border border-blue-100">
                <h3 class="text-lg font-bold text-blue-900 mb-4">📄 Repositorio de Archivos Digitales</h3>
                
                @if($documents->isEmpty())
                    <p class="text-sm text-gray-500 text-center py-4">No hay documentos registrados en la plataforma todavía.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-900 text-white text-xs uppercase">
                                    <th class="p-3 rounded-l">Título / Documento</th>
                                    <th class="p-3">Subido Por</th>
                                    <th class="p-3">Fecha de Registro</th>
                                    <th class="p-3 text-center rounded-r">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @foreach($documents as $doc)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-3 font-medium text-gray-800">{{ $doc->title }}</td>
                                        <td class="p-3">
                                            <span class="block font-semibold text-gray-700">{{ $doc->user->name }}</span>
                                            <span class="text-[10px] bg-blue-100 text-blue-800 px-1.5 py-0.5 rounded-full font-bold">{{ $doc->user->role }}</span>
                                        </td>
                                        <td class="p-3 text-gray-500">{{ $doc->created_at->format('d/m/Y h:i A') }}</td>
                                        <td class="p-3 text-center">
                                            <a href="{{ route('documents.download', $doc->id) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold text-xs px-4 py-1.5 rounded transition shadow">
                                                ⬇️ Descargar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>