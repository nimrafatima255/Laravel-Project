<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    // Display all articles
    public function index()
    {
        $articles = Article::all();

        return view('articles.index', compact('articles'));
    }


    // Show form to create article
    public function create()
    {
        return view('articles.create');
    }


    // Store article in database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        Article::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('articles.index')
                         ->with('success', 'Article created successfully');
    }


    // Display single article
    public function show($id)
    {
        $article = Article::findOrFail($id);

        return view('articles.show', compact('article'));
    }


    // Show edit form
    public function edit($id)
    {
        $article = Article::findOrFail($id);

        return view('articles.edit', compact('article'));
    }


    // Update article
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        $article = Article::findOrFail($id);

        $article->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('articles.index')
                         ->with('success', 'Article updated successfully');
    }


    // Delete article
    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        $article->delete();

        return redirect()->route('articles.index')
                         ->with('success', 'Article deleted successfully');
    }
}