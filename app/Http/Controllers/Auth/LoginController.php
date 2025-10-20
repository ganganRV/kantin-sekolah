<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari user berdasarkan username (password tanpa hash!)
        $user = User::where('username', $request->username)
                    ->where('password', $request->password)
                    ->first();

        if ($user) {
            // Simpan ke session
            Session::put('user_id', $user->id_user);
            Session::put('user_role', $user->role);
            Session::put('user_nama', $user->nama);

            // Redirect berdasarkan role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'kasir1':
                    return redirect()->route('kasir1.dashboard');
                case 'kasir2':
                    return redirect()->route('kasir2.dashboard');
                default:
                    return redirect('/login')->with('error', 'Role tidak dikenali.');
            }
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request)
    {
        Session::flush();
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}