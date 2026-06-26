<?php

namespace App\Http\Controllers;

use App\Models\Profile;

class AboutController extends Controller
{
    public function index()
    {
        $profile = Profile::latest()->first();

        return view('about', compact('profile'));
    }
}