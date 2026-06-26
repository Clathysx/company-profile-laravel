<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::latest()->get();

        return view('admin.profiles.index', compact('profiles'));
    }

   public function create()
{
    if (Profile::count() >= 1) {
        return redirect('/admin/profiles')->with('success', 'Profile perusahaan sudah tersedia. Silakan edit data yang ada.');
    }

    return view('admin.profiles.create');
}

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'about' => 'required',
            'vision' => 'required',
            'mission' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaLogo = null;

        if ($request->hasFile('logo')) {
            $namaLogo = time() . '.' . $request->logo->extension();
            $request->logo->move(public_path('images'), $namaLogo);
        }

        Profile::create([
            'company_name' => $request->company_name,
            'about' => $request->about,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'logo' => $namaLogo,
        ]);

        return redirect('/admin/profiles')->with('success', 'Profile perusahaan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $profile = Profile::findOrFail($id);

        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $request->validate([
            'company_name' => 'required',
            'about' => 'required',
            'vision' => 'required',
            'mission' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaLogo = $profile->logo;

        if ($request->hasFile('logo')) {
            if ($profile->logo && File::exists(public_path('images/' . $profile->logo))) {
                File::delete(public_path('images/' . $profile->logo));
            }

            $namaLogo = time() . '.' . $request->logo->extension();
            $request->logo->move(public_path('images'), $namaLogo);
        }

        $profile->update([
            'company_name' => $request->company_name,
            'about' => $request->about,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'logo' => $namaLogo,
        ]);

        return redirect('/admin/profiles')->with('success', 'Profile perusahaan berhasil diubah.');
    }

    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        if ($profile->logo && File::exists(public_path('images/' . $profile->logo))) {
            File::delete(public_path('images/' . $profile->logo));
        }

        $profile->delete();

        return redirect('/admin/profiles')->with('success', 'Profile perusahaan berhasil dihapus.');
    }
}