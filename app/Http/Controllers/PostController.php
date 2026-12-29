<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->with('category');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->withCount(['posts' => function ($q) {
            $q->published();
        }])->get();

        $recentPosts = Post::published()->orderBy('published_at', 'desc')->take(5)->get();

        return view('posts.index', compact('posts', 'categories', 'recentPosts'));
    }

    public function show($slug)
    {
        $post = Post::published()->where('slug', $slug)->with(['category', 'author'])->firstOrFail();
        $post->increment('views_count');

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where('type', $post->type)
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
