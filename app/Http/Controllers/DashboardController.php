<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Service;
use App\Models\Gallery;
use App\Models\Profile;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNews = News::count();
        $totalServices = Service::count();
        $totalGalleries = Gallery::count();
        $totalProfiles = Profile::count();

        return view('admin.dashboard', compact(
            'totalNews',
            'totalServices',
            'totalGalleries',
            'totalProfiles'
        ));
    }
}