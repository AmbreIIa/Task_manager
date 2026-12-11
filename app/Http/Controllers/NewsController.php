<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $newsList = News::with('user')->withCount('comments')->latest()->paginate(6);
        return view('news.index', compact('newsList'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|min:3|max:255',
            'content' => 'required|string|min:10',
        ]);

        $request->user()->news()->create($validated);

        return redirect()->route('news.index')->with('success', 'Новину успішно опубліковано!');
    }

    public function show(News $news)
    {
        $news->load(['user', 'comments.user']);
        return view('news.show', compact('news'));
    }

    public function edit(News $news)
    {
        abort_if($news->user_id !== auth()->id(), 403);
        return view('news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        abort_if($news->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title'   => 'required|string|min:3|max:255',
            'content' => 'required|string|min:10',
        ]);

        $news->update($validated);

        return redirect()->route('news.show', $news)->with('success', 'Новину оновлено!');
    }

    public function destroy(News $news)
    {
        abort_if($news->user_id !== auth()->id(), 403);
        $news->delete();

        return redirect()->route('news.index')->with('success', 'Новину видалено.');
    }
}