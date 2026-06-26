<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminGalleryController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $galleries = Gallery::when($search, function ($query, $search) {
        return $query->where('title', 'like', '%' . $search . '%');
    })->latest()->paginate(5);

    return view('admin.galleries.index', compact('galleries', 'search'));
}

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaGambar = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $namaGambar);

        Gallery::create([
            'title' => $request->title,
            'image' => $namaGambar,
        ]);

        return redirect('/admin/galleries')->with('success', 'Gallery berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);

        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaGambar = $gallery->image;

        if ($request->hasFile('image')) {
            if ($gallery->image && File::exists(public_path('images/' . $gallery->image))) {
                File::delete(public_path('images/' . $gallery->image));
            }

            $namaGambar = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $namaGambar);
        }

        $gallery->update([
            'title' => $request->title,
            'image' => $namaGambar,
        ]);

        return redirect('/admin/galleries')->with('success', 'Gallery berhasil diubah.');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->image && File::exists(public_path('images/' . $gallery->image))) {
            File::delete(public_path('images/' . $gallery->image));
        }

        $gallery->delete();

        return redirect('/admin/galleries')->with('success', 'Gallery berhasil dihapus.');
    }
}