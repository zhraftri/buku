<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'jurusan' => 'required|string|max:255',
            'nisn' => 'required|string|max:50|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => explode('@', $request->email)[0], // auto-generate name from email for now
            'email' => $request->email,
            'jurusan' => $request->jurusan,
            'nisn' => $request->nisn,
            'role' => 'siswa',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('student.home');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,siswa'
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'role' => $request->role])) {
            $request->session()->regenerate();
            
            if ($request->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('student.home');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records or role is incorrect.',
        ])->withInput($request->only('email', 'role'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
