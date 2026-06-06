<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Trae los eventos ordenados por fecha cercana
        $events = Event::orderBy('event_date', 'asc')->get();
        return view('calendar', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'nullable',
        ]);

        Event::create($request->all());

        return redirect()->route('calendar.index');
    }
}