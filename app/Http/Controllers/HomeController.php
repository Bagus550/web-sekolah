<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\PpdbPeriod;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)->orderBy('order')->get();
        
        $latestPosts = Post::published()
            ->whereIn('type', ['news', 'article'])
            ->with('category')
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();

        $announcements = Post::published()
            ->where('type', 'announcement')
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        $agendas = Post::published()
            ->where('type', 'agenda')
            ->orderBy('event_date', 'asc')
            ->take(4)
            ->get();

        $achievements = Achievement::orderBy('year', 'desc')
            ->take(4)
            ->get();

        $teachersCount = Teacher::where('is_active', true)->count();
        $achievementsCount = Achievement::count();
        $activePpdb = PpdbPeriod::where('is_active', true)->first();

        $settings = SiteSetting::all()->pluck('value', 'key');

        return view('home', compact(
            'banners',
            'latestPosts',
            'announcements',
            'agendas',
            'achievements',
            'teachersCount',
            'achievementsCount',
            'activePpdb',
            'settings'
        ));
    }
}
