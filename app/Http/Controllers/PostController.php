<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\News;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('blog', compact('posts'));
    }

    public function news()
    {
        $news = News::all();
        return view('news', compact('news'));
    }
    public function showNews($id)
{
    $item = News::findOrFail($id);

    return view('news-detail', compact('item'));
}
}