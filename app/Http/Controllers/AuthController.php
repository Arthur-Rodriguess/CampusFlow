<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.registerForm');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()]
        ]);

        User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'role_id' => Role::where('name', 'solicitante')->value('id')
        ]);

        return redirect()->route('auth.showLogin');
    }

    public function showLogin()
    {
        return view('auth.loginForm');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)->letters()->numbers()]
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            return redirect()->route('auth.showLogin');
        }

        if (!Hash::check($data['password'], $user->password)) {
            return redirect()->route('auth.showLogin');
        }

        $request->session()->put('user_id', $user->id);
        
        return redirect()->route('auth.showLogin');
    }
}