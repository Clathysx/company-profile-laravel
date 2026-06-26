<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $services = Service::when($search, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%');
        })->latest()->paginate(5);

        return view('admin.services.index', compact('services', 'search'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required',
            'what_we_do' => 'nullable',
            'why_choose_us' => 'nullable',
        ]);

        $namaGambar = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $namaGambar);

        Service::create([
            'title' => $request->title,
            'image' => $namaGambar,
            'description' => $request->description,
            'what_we_do' => $request->what_we_do,
            'why_choose_us' => $request->why_choose_us,
        ]);

        return redirect('/admin/services')->with('success', 'Service berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required',
            'what_we_do' => 'nullable',
            'why_choose_us' => 'nullable',
        ]);

        $namaGambar = $service->image;

        if ($request->hasFile('image')) {
            if ($service->image && File::exists(public_path('images/' . $service->image))) {
                File::delete(public_path('images/' . $service->image));
            }

            $namaGambar = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $namaGambar);
        }

        $service->update([
            'title' => $request->title,
            'image' => $namaGambar,
            'description' => $request->description,
            'what_we_do' => $request->what_we_do,
            'why_choose_us' => $request->why_choose_us,
        ]);

        return redirect('/admin/services')->with('success', 'Service berhasil diubah.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->image && File::exists(public_path('images/' . $service->image))) {
            File::delete(public_path('images/' . $service->image));
        }

        $service->delete();

        return redirect('/admin/services')->with('success', 'Service berhasil dihapus.');
    }
}