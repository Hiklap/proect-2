<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\News;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function events()
    {
        $events = Event::all();
        return view('admin.events', compact('events'));
    }

    public function news()
    {
        $news = News::all();
        return view('admin.news', compact('news'));
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
        ]);

        Event::create($request->all());
        return redirect()->route('admin.events')->with('success', 'Мероприятие добавлено!');
    }

    public function storeNews(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'publish_date' => 'required|date',
        ]);

        News::create($request->all());
        return redirect()->route('admin.news')->with('success', 'Новость добавлена!');
    }

    public function deleteEvent($id)
    {
        Event::destroy($id);
        return redirect()->route('admin.events')->with('success', 'Мероприятие удалено!');
    }

    public function deleteNews($id)
    {
        News::destroy($id);
        return redirect()->route('admin.news')->with('success', 'Новость удалена!');
    }
}
