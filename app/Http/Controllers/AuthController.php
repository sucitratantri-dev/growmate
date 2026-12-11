<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // LOGIN CUSTOMER DAN SELLER
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $data = $r->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($data, $r->boolean('remember'))) {
            $r->session()->regenerate();

            $user = Auth::user();

            // Admin tidak boleh login melalui halaman umum
            if ($user->role === 'admin') {
                Auth::logout();
                $r->session()->invalidate();
                $r->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Admin harus login melalui halaman khusus Admin.',
                    ]);
            }

            if ($user->role === 'seller') {
                return redirect()->route('seller.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])
            ->onlyInput('email');
    }


    // LOGIN KHUSUS ADMIN
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }
    
    public function adminLogin(Request $r)
    {
        $data=$r->validate(['email'=>'required|email','password'=>'required|string']);
        if(!Auth::attempt($data+['role'=>'admin'],false)) return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
        $r->session()->regenerate();
        $r->session()->put('admin_last_activity',now()->timestamp);
        return redirect()->route('admin.dashboard');
    }

    // REGISTER CUSTOMER
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|min:8|confirmed',
        ]);

        $u = User::create([
            ...$d,
            'role' => 'customer',
        ]);

        Auth::login($u);

        return redirect()
            ->route('home')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di Growmate!');
    }

    // LOGOUT
    public function logout(Request $r)
    {
        Auth::logout();

        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil keluar.');
    }
}
