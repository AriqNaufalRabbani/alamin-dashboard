<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class LoginController extends Controller
{

    public static function index()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    public function process(Request $request)
    {
        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
            'is_active' => true
        ])) {
            // return redirect()->route('dashboard');
            return response()->json([
                'redirect' => route('dashboard')
            ]);
        }

        // return back()->with('error','Username atau Password salah');
        return response()->json([
            'message' => 'Username atau password salah.'
        ], 401);
    }

    public static function logout()
    {

    }
}