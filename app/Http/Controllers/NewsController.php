<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NewsController extends Controller
{
    public function list()
{
    $news = News::orderBy('publish_date', 'desc')->paginate(4); // Пагинация
    return view('news', compact('news'));
}


    public function show($id)
{
    $newsItem = News::findOrFail($id);
    return view('news.show', compact('newsItem'));
}


    public function edit($id)
    {
        $news = News::findOrFail($id);

        $news->publish_date = Carbon::parse($news->publish_date);
        return view('admin.edit_news', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'publish_date' => 'required|date',
        ]);

        $news = News::findOrFail($id);
        $news->update($request->all());

        return redirect()->route('admin.news')->with('success', 'Новость обновлена!');
    }
}

