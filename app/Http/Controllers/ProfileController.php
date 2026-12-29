<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        return view('pages.profile', compact('settings'));
    }

    public function teachers(Request $request)
    {
        $query = Teacher::where('is_active', true)->orderBy('order');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        $teachers = $query->get();
        return view('pages.teachers', compact('teachers'));
    }

    public function achievements(Request $request)
    {
        $query = Achievement::orderBy('year', 'desc');
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }
        $achievements = $query->paginate(12)->withQueryString();
        return view('pages.achievements', compact('achievements'));
    }

    public function facilities()
    {
        $facilities = Facility::orderBy('order')->get();
        return view('pages.facilities', compact('facilities'));
    }

    public function boarding()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        return view('pages.boarding', compact('settings'));
    }
}
