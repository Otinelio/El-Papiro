<?php

use App\Http\Controllers\Client\ClientAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\CommandeController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// Route::get('/test-mail', function () {
//     $commande = \App\Models\Commande::first();

//     $emailService = new \App\Services\EmailService();
//     $result = $emailService->sendOrderConfirmation($commande);

//     dd($result, $commande->email_client);
// });

// Route::get('/', function () {
//     return view('welcome');
// });

Route::redirect('/', '/accueil');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('commandes')->group(function () {
    Route::get('/', [CommandeController::class, 'index'])->name('user.commandes.index');
    Route::get('/{commande}', [CommandeController::class, 'show'])->name('user.commandes.show');
    Route::post('/clear', [CommandeController::class, 'clear'])->middleware('auth')->name('user.commandes.clear');
});


require __DIR__ . '/auth.php';

// Routes d'accès administrateur
Route::get('/admin-access', [App\Http\Controllers\AdminAccessController::class, 'showAccessForm'])
    ->name('admin.access.check');
Route::post('/admin-access', [App\Http\Controllers\AdminAccessController::class, 'verifyAccess'])
    ->name('admin.access.verify');

// Route de confirmation d'inscription
Route::get('/register/confirmation', [App\Http\Controllers\Auth\RegisteredUserController::class, 'confirmation'])
    ->name('register.confirmation');

// Préfixe /client et nommage client.*
Route::prefix('client/')->name('client.')->group(function () {

    // 🔹 Routes accessibles uniquement aux invités (non connectés)
    Route::middleware('guest')->group(function () {
        // Formulaire d'inscription
        Route::get('register', [ClientAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [ClientAuthController::class, 'register'])->name('register.submit');

        // Formulaire de connexion
        Route::get('login', [ClientAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [ClientAuthController::class, 'login'])->name('login.submit');
    });

    // 🔹 Routes accessibles uniquement aux utilisateurs connectés
    Route::middleware('auth.client')->group(function () {
        // Déconnexion
        Route::post('logout', [ClientAuthController::class, 'logout'])->name('logout');

        // Page d'accueil du client (tableau de bord simple ou boutique)
        Route::get('home', [UserController::class, 'index'])->name('home');

        // Mise à jour du profil (popup)
        Route::post('profile', [ClientAuthController::class, 'updateProfile'])->name('profile.update');

        // Mot de passe oublié (email via Laravel Mail)
        Route::post('password/forgot', [ClientAuthController::class, 'sendResetCode'])->name('password.forgot.send');
        Route::post('password/reset', [ClientAuthController::class, 'resetPassword'])->name('password.reset');

        // Mot de passe oublié via téléphone (Twilio Verify: SMS/WhatsApp)
        Route::post('password/forgot-phone', [ClientAuthController::class, 'sendResetCodePhone'])->name('password.forgot.phone.send');
        Route::post('password/reset-phone', [ClientAuthController::class, 'resetPasswordPhone'])->name('password.reset.phone');
    });
});

// Admin route
require __DIR__ . '/admin.php';

// Staff route
require __DIR__ . '/staff.php';

// User route
require __DIR__ . '/user.php';

// Panier route
require __DIR__ . '/panier.php';

// Client auth route
require __DIR__ . '/client.php';

// // Checkout route
// require __DIR__.'/check-out.php';

// // Commande route
// require __DIR__.'/commande.php';

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
