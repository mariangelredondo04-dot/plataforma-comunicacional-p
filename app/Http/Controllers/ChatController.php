<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $messages = Message::with('user')->latest()->take(50)->get()->reverse();
        return view('chat', compact('messages'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        
        auth()->user()->messages()->create([
            'body' => $request->body,
        ]);

        
        \App\Models\Log::register(
            'Envió un mensaje', 
            'Contenido: ' . \Illuminate\Support\Str::limit($request->body, 30)
        );

    
        return back();
    }
}