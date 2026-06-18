<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index()
    {
        $stories = \App\Models\Story::where('status', 'approved')->latest()->get();
        return view('stories.index', compact('stories'));
    }

    public function create()
    {
        return view('stories.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'content' => 'required|string',
        ]);

        \App\Models\Story::create($validated);

        return redirect()->route('stories.index')->with('success', 'Cerita Anda telah dikirim dan menunggu moderasi. Terima kasih telah berbagi!');
    }

}
