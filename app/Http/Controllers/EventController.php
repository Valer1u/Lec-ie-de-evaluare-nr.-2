<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
   public function index()
{
    $events = \App\Models\Event::orderBy('date', 'asc')->get();
    return view('events.index', compact('events'));
}

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'nullable|date_format:H:i',
        ]);

        // return 'Store called with ' . $request->title;
        $event = new \App\Models\Event();
        $event->title = $request->title;
        $event->description = $request->description;
        $event->date = $request->date;
        $event->time = $request->time;
        $event->location = $request->location;
        $event->save();
        return redirect()->route('events.index')->with('success', 'Eveniment adăugat!');
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'nullable|date_format:H:i',
        ]);

        $event->update($request->all());
        return redirect()->route('events.index')->with('success', 'Eveniment actualizat!');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Eveniment șters!');
    }
}