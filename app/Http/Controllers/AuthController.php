<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * HALAMAN LOGIN
     */
    public function login()
    {
        return view('page.auth.login');
    }

    /**
     * PROSES LOGIN
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        /**
         * LOGIN DENGAN USERNAME
         */
        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {

            $request->session()->regenerate();

            $user = Auth::user();

            /**
             * CEK STATUS AKUN
             */
            if ($user->status == 'Nonaktif') {

                Auth::logout();

                return back()->withErrors([
                    'username' => 'Akun Anda telah dinonaktifkan.'
                ])->onlyInput('username');
            }

            /**
             * CEK ROLE
             */
            if ($user->role == 'admin') {

                return redirect('/admin/dashboard');

            } elseif ($user->role == 'divisi_pemohon') {

                return redirect('/divisi-pemohon/dashboard');

            } elseif ($user->role == 'staff_pengadaan') {

                return redirect('/staff-pengadaan/dashboard');

            } else {

                Auth::logout();

                return back()->withErrors([
                    'username' => 'Role tidak dikenali.'
                ]);
            }
        }

        return back()->withErrors([
            'username' => 'Username atau Password salah.'
        ])->onlyInput('username');
    }

    /**
     * HALAMAN LUPA PASSWORD
     */
    public function forgotPassword()
    {
        return view('page.auth.forgot-password');
    }

    /**
     * HALAMAN REGISTRASI
     */
    public function register()
    {
        return view('page.auth.register');
    }

    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');
    }
}