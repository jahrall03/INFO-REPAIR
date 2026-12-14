<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Vérifier les identifiants et connecter l'utilisateur
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
    ->intended(route('dashboard'))
    ->with('success', 'Connexion réussie.');
        }

        return back()
            ->withErrors([
                'email' => 'Adresse e-mail ou mot de passe incorrect.',
            ])
            ->onlyInput('email');
    }

    // Déconnecter l'utilisateur
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Vous êtes déconnecté.');
    }
}
