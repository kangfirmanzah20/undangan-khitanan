<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // 🔒 MENAMPILKAN FORM LOGIN HANYA UNTUK ADMIN
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke admin dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.auth.login');
    }

    // 🔒 PROSES LOGIN - HANYA ADMIN YANG BISA LOGIN
    public function login(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email', // ✅ GUNAKAN EMAIL
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Coba login dengan email dan password
        $credentials = [
            'email' => $request->email, // ✅ GUNAKAN EMAIL
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            // 🔒 CEK APAKAH USER ADALAH ADMIN
            if (!Auth::user()->isAdmin()) {
                // Jika bukan admin, logout dan tampilkan error
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return back()->withErrors([
                    'email' => 'Hanya administrator yang dapat mengakses sistem ini.',
                ])->withInput();
            }

            $request->session()->regenerate();

            // Redirect ke admin dashboard
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.', // ✅ UPDATE ERROR MESSAGE
        ])->withInput();
    }

    // 🔒 ADMIN DASHBOARD
    public function adminDashboard()
    {
        // Middleware sudah handle auth & admin check
        $admin = Auth::user();
        $totalUsers = User::count();
        $activeUsers = User::active()->count();
        $adminUsers = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact('admin', 'totalUsers', 'activeUsers', 'adminUsers'));
    }

    // 🔒 LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }
}