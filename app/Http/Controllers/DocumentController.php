<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        // Trae todos los documentos con la información del usuario que los subió
        $documents = Document::with('user')->latest()->get();
        return view('documents', compact('documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:10240', // Máx 10MB
        ]);

        // Guardar el archivo físico en la carpeta storage/app/public/documents
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');

            // Guardar el registro en la base de datos
            auth()->user()->documents()->create([
                'title' => $request->title,
                'file_path' => $path,
            ]);
        }

        return redirect()->route('documents.index');
    }

    public function download(Document $document)
    {
        // Permite descargar el archivo real desde el almacenamiento
        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path);
        }

        return redirect()->route('documents.index')->with('error', 'El archivo no existe.');
    }
}