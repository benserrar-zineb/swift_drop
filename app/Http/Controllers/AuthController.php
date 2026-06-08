<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            return match($user->role) {
                'admin'      => redirect('/admin/dashboard'),
                'commercant' => redirect('/commercant/dashboard'),
                'livreur'    => redirect('/livreur/dashboard'),
            };
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:20',
            'password'  => 'required|min:6|confirmed',
            'role'      => 'required|in:commercant,livreur',
        ], [
            'name.required'      => 'Le nom est obligatoire',
            'email.required'     => 'L\'email est obligatoire',
            'email.unique'       => 'Cet email est déjà utilisé',
            'telephone.required' => 'Le téléphone est obligatoire',
            'password.required'  => 'Le mot de passe est obligatoire',
            'password.min'       => 'Le mot de passe doit avoir au moins 6 caractères',
            'password.confirmed' => 'Les mots de passe ne correspondent pas',
            'role.required'      => 'Veuillez choisir un rôle',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'password'  => bcrypt($request->password),
            'role'      => $request->role,
        ]);

        Auth::login($user);

        return match($user->role) {
            'commercant' => redirect('/commercant/dashboard'),
            'livreur'    => redirect('/livreur/dashboard'),
        };
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}