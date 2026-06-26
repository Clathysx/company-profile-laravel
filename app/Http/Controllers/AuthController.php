<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'admin_id' => $user->id,
                'admin_name' => $user->name,
            ]);

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_name']);

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}