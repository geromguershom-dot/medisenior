<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ===== AFFICHER LA PAGE DE CONNEXION =====
    public function showLogin()
    {
        return view('auth.login');
    }

    // ===== TRAITER LA CONNEXION =====
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'L\'adresse e-mail est obligatoire.',
            'email.email'       => 'L\'adresse e-mail n\'est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')
                ->with('success', '👋 Bienvenue, ' . Auth::user()->name . ' ! Connexion réussie.');
        }

        return back()->withErrors([
            'email' => '❌ Email ou mot de passe incorrect.',
        ])->withInput($request->only('email'));
    }

    // ===== AFFICHER LA PAGE D'INSCRIPTION =====
    public function showRegister()
    {
        return view('auth.register');
    }

    // ===== TRAITER L'INSCRIPTION =====
    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|min:3|max:255',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'password'      => 'required|string|min:8|confirmed',
        ], [
            'name.required'        => 'Le nom complet est obligatoire.',
            'name.min'             => 'Le nom doit contenir au moins 3 caractères.',
            'name.max'             => 'Le nom ne peut pas dépasser 255 caractères.',
            'email.required'       => 'L\'adresse e-mail est obligatoire.',
            'email.email'          => 'L\'adresse e-mail n\'est pas valide.',
            'email.unique'         => 'Cette adresse e-mail est déjà utilisée.',
            'password.required'    => 'Le mot de passe est obligatoire.',
            'password.min'         => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed'   => 'Les mots de passe ne correspondent pas.',
            'date_of_birth.before' => 'La date de naissance doit être dans le passé.',
        ]);

        User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'phone'         => $request->phone,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect()->route('login')
            ->with('success', '🎉 Inscription réussie ! Vous pouvez maintenant vous connecter.');
    }

    // ===== DÉCONNEXION =====
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', '👋 Déconnexion réussie ! À bientôt.');
    }
}