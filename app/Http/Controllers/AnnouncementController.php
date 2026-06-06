<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->get();
        return view('announcements', compact('announcements'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ]);

    
    $announcement = Announcement::create([
        'title' => $request->title,
        'content' => $request->content,
        'author' => auth()->user()->name,
    ]);

   
    \App\Models\Log::register('Publicó un Comunicado', 'Asunto: ' . $request->title);

    return back()->with('success', 'Comunicado publicado con éxito.');
}
}