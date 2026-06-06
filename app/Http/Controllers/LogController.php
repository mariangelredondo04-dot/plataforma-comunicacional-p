<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index()
    {
        // Solo permitimos el acceso al Administrador por seguridad
        if (auth()->user()->role !== 'Administrador') {
            abort(403, 'No tienes autorización para ver la bitácora del sistema.');
        }

        // Trae los últimos movimientos registrados
        $logs = Log::latest()->get();
        return view('logs', compact('logs'));
    }
}