<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::withCount('items')->orderBy('event_date', 'desc')->paginate(12);
        return view('pages.gallery', compact('galleries'));
    }

    public function show($slug)
    {
        $gallery = Gallery::where('slug', $slug)->with('items')->firstOrFail();
        return view('pages.gallery_show', compact('gallery'));
    }
}
