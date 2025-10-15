<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        return Inertia::render('News/Index', ['news' => $news]);
    }

    public function create()
    {
        return Inertia::render('News/Create', [
            'title' => 'Crear Noticia',
            'routeName' => 'news.'
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        News::create($data);
        return redirect()->route('news.index')->with('success', 'Noticia creada correctamente');
    }

    public function edit(News $news)
    {
        return Inertia::render('News/Edit', [
            'news' => $news,
            'title' => 'Editar Noticia',
            'routeName' => 'news.'
        ]);
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        $news->update($data);
        return redirect()->route('news.index')->with('success', 'Noticia actualizada correctamente');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')->with('success', 'Noticia eliminada correctamente');
    }
}
