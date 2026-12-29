<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $query = Download::where('is_active', true);

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        $downloads = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $categories = Download::where('is_active', true)->distinct()->pluck('category');

        return view('downloads.index', compact('downloads', 'categories'));
    }

    public function download($id)
    {
        $file = Download::where('is_active', true)->findOrFail($id);
        $file->increment('download_count');

        $path = storage_path('app/public/' . $file->file_path);
        if (file_exists($path)) {
            return response()->download($path);
        }

        return back()->with('error', 'Berkas tidak ditemukan di server.');
    }
}
