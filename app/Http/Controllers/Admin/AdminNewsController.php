<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminNewsController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $news = News::when($search, function ($query, $search) {
        return $query->where('title', 'like', '%' . $search . '%');
    })->latest()->paginate(5);

    return view('admin.news.index', compact('news', 'search'));
}

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'content' => 'required',
            'published_date' => 'required|date',
        ]);

        $namaGambar = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $namaGambar);

        News::create([
            'title' => $request->title,
            'image' => $namaGambar,
            'content' => $request->content,
            'published_date' => $request->published_date,
        ]);

        return redirect('/admin/news')->with('success', 'News berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);

        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'content' => 'required',
            'published_date' => 'required|date',
        ]);

        $namaGambar = $news->image;

        if ($request->hasFile('image')) {
    if ($news->image && File::exists(public_path('images/' . $news->image))) {
        File::delete(public_path('images/' . $news->image));
    }

    $namaGambar = time() . '.' . $request->image->extension();
    $request->image->move(public_path('images'), $namaGambar);
}

        $news->update([
            'title' => $request->title,
            'image' => $namaGambar,
            'content' => $request->content,
            'published_date' => $request->published_date,
        ]);

        return redirect('/admin/news')->with('success', 'News berhasil diubah.');
    }

        public function destroy($id)
{
    $news = News::findOrFail($id);

    if ($news->image && File::exists(public_path('images/' . $news->image))) {
        File::delete(public_path('images/' . $news->image));
    }

    $news->delete();

    return redirect('/admin/news')->with('success', 'News berhasil dihapus.');
}

    public function reportPdf()
    {
        $news = News::latest()->get();

        $pdf = Pdf::loadView('admin.news.report_pdf', compact('news'));

        return $pdf->download('laporan-news.pdf');
    }
}