<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class AuthController extends Controller
{
    public function loginIndex()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        // Validasi
        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);

        $loginField = filter_var($request->email, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $credentials = [
            $loginField => $request->email,
            'password'  => $request->password,
        ];

        $remember = $request->remember == "on" ? true : false;

        // Coba login
        if (auth()->attempt($credentials, $remember)) {

            // regenerate session (keamanan)
            $request->session()->regenerate();

            return redirect()->route("dashboard");
        }

        // Jika gagal
        return response()->json([
            'success' => false,
            'message' => 'Email/username atau password salah.'
        ], 401);
    }

    public function registerIndex()
    {
        return view('auth.register');
    }

    public function registerPost(Request $request)
    {


        $user = User::create([
            // 'name'     => $request->input("username"),
            'email'    => $request->input("email"),
            'name' => $request->input("username"),
            'password' => Hash::make($request->input("password")),
        ]);

        // Auto login (opsional)
        Auth::login($user);

        return redirect()->route("dashboard");
    }
}
