<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Service;
use App\Models\Gallery;
use App\Models\Profile;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::latest()->first();
        $services = Service::latest()->take(2)->get();
        $news = News::latest()->take(3)->get();
        $galleries = Gallery::latest()->take(6)->get();

        return view('home', compact(
            'profile',
            'services',
            'news',
            'galleries'
        ));
    }
}