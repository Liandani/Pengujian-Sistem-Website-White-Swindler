<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comic;

class ComicController extends Controller
{
    public function index(Request $request)
    {
        $query = Comic::query();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $comics = $query->get();
        $categories = Comic::select('category')->distinct()->pluck('category');

        return view('comics.index', compact('comics', 'categories'));
    }

    public function show($slug)
    {
        $comic = \App\Models\Comic::where('slug', $slug)->firstOrFail();
        return view('comics.show', compact('comic'));
    }

}
