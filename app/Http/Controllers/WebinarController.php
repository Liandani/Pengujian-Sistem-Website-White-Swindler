<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebinarController extends Controller
{
    public function index()
    {
        $webinars = \App\Models\Webinar::latest()->get();
        return view('webinars.index', compact('webinars'));
    }

    public function show($slug)
    {
        $webinar = \App\Models\Webinar::where('slug', $slug)->firstOrFail();
        return view('webinars.show', compact('webinar'));
    }

}
