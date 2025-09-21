<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Panier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientAuthController extends Controller
{
    // Affiche le formulaire d'inscription client
    // public function showRegister()
    // { 
    //     return view('client.register');
    // }

    // Traite l'inscription
    // public function register(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'phone' => 'required|string|unique:users,phone',
    //         'password' => 'required|string|min:6|confirmed',
    //     ]);

    //     // Générer un email de substitution unique pour respecter la contrainte BD (email unique et non nul)
    //     $baseEmail = preg_replace('/[^0-9]/', '', $request->phone) ?: 'client';
    //     $email = $baseEmail . '@client.local';
    //     $suffix = 1;
    //     while (User::where('email', $email)->exists()) {
    //         $email = $baseEmail . "+{$suffix}@client.local";
    //         $suffix++;
    //     }

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $email,
    //         'phone' => $request->phone,
    //         'password' => Hash::make($request->password),
    //         'role' => 'user', // toujours user pour ce controller
    //     ]);

    //     // Connecter automatiquement l'utilisateur
    //     Auth::login($user);

    //     // Transférer le panier de la session vers l'utilisateur
    //     if (session()->has('session_id')) {
    //         $sessionId = session('session_id');
    //         Panier::where('session_id', $sessionId)->update(['user_id' => $user->id, 'session_id' => null]);
    //     }

    //     return redirect()->route('user.index')->with('success', 'Inscription réussie !');
    // }

    // Affiche le formulaire de connexion client
    // public function showLogin()
    // {
    //     return view('client.login');
    // }

    // Traite la connexion
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'phone' => 'required|string',
    //         'password' => 'required|string',
    //     ]);

    //     $remember = (bool) $request->boolean('remember');
    //     if (Auth::attempt(['phone' => $request->phone, 'password' => $request->password, 'role' => 'user'], $remember)) {
    //         $request->session()->regenerate();

    //         // Transfert panier de session vers user
    //         if (session()->has('session_id')) {
    //             $sessionId = session('session_id');
    //             Panier::where('session_id', $sessionId)->update(['user_id' => Auth::id(), 'session_id' => null]);
    //         }

    //         return redirect()->route('user.index');
    //     }

    //     return back()->withErrors(['phone' => 'Numéro ou mot de passe incorrect'])->withInput();
    // }

    // Déconnexion client
    // public function logout(Request $request)
    // {
    //     Auth::logout();
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect()->route('client.login');
    // }
}
