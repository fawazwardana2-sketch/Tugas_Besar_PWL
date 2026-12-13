<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showUserLogin()
    {
        return view('auth.login');
    }

    public function loginUser(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = $request->input('email');

        // Deteksi otomatis: login memakai email atau username/name
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $fieldType = 'email';
        } else {
            $fieldType = Schema::hasColumn('users', 'username') ? 'username' : 'name';
        }

        if (Auth::attempt([$fieldType => $loginInput, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Tolak jika akun admin mencoba masuk lewat login peminjam
            if (Schema::hasColumn('users', 'role') && strtolower(Auth::user()->role ?? '') === 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun admin tidak dapat masuk melalui halaman peminjam.',
                ])->onlyInput('email');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email/Username atau kata sandi peminjam tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $hasUsername = Schema::hasColumn('users', 'username');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        if ($hasUsername) {
            $rules['username'] = ['required', 'string', 'max:255', 'unique:users,username'];
        }

        $validated = $request->validate($rules);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);

        if ($hasUsername) {
            $user->username = $validated['username'];
        }

        if (Schema::hasColumn('users', 'role')) {
            $user->role = 'peminjam';
        }

        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = $request->input('email');

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $fieldType = 'email';
        } else {
            $fieldType = Schema::hasColumn('users', 'username') ? 'username' : 'name';
        }

        if (Auth::attempt([$fieldType => $loginInput, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Pastikan hanya akun role admin yang diizinkan masuk
            if (Schema::hasColumn('users', 'role') && strtolower(Auth::user()->role ?? '') !== 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akses ditolak. Akun ini bukan akun administrator.',
                ])->onlyInput('email');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email/Username atau kata sandi admin tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $isAdmin = Auth::check()
            && Schema::hasColumn('users', 'role')
            && strtolower(Auth::user()->role ?? '') === 'admin';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect($isAdmin ? route('admin.login') : route('login'));
    }
}