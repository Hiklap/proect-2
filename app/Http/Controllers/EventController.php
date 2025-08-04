<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Получаем 3 мероприятия текущего месяца или следующего
        $events = Event::whereMonth('event_date', now()->month)
            ->orWhereMonth('event_date', now()->addMonth()->month)
            ->orderBy('event_date', 'asc')
            ->take(3)
            ->get();

        return view('home', compact('events'));
    }

    public function list()
    {
        $events = Event::where('event_date', '>=', now())
            ->orderBy('event_date', 'asc')
            ->paginate(4);

        return view('events', compact('events'));
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.edit_events', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
        ]);

        $event = Event::findOrFail($id);
        $event->update($request->all());

        return redirect()->route('admin.events')->with('success', 'Мероприятие обновлено!');
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', compact('event'));
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('admin.events')->with('success', 'Мероприятие удалено!');
    }
}
