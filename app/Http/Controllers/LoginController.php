<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('username', $request->username)
                    ->where('password', $request->password)
                    ->first();

        if ($user) {

            session([
                'id_user' => $user->id_user,
                'username' => $user->username,
                'role' => $user->role
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau Password Salah');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/');
    }
}