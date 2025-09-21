<?php

use App\Http\Controllers\User\CheckOutController;
use App\Http\Controllers\User\CommandeController;
use App\Http\Controllers\User\FavorisController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/accueil', [UserController::class, 'index'])->name('user.index');
Route::get('boutique/', [UserController::class, 'boutique'])->name('user.boutique');
Route::get('detail-boutique/{slug}', [UserController::class, 'detailboutique'])->name('user.detailboutique');
Route::get('panier/', [UserController::class, 'panier'])->name('user.panier');

Route::get('check-out/', [CheckOutController::class, 'show'])->name('user.checkout');
Route::post('check-out/', [CheckOutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/resume/{numero_commande}', [CheckOutController::class, 'resume'])->name('checkout.resume');

Route::post('/checkout/resend-whatsapp/{commande}', [CheckOutController::class, 'resendWhatsApp'])->name('checkout.resend.whatsapp');
Route::post('/checkout/resend-sms/{commande}', [CheckOutController::class, 'resendSMS'])->name('checkout.resend.sms');
Route::post('/checkout/resend-email/{commande}', [CheckOutController::class, 'resendEmail'])->name('checkout.resend.email');
// Route::post('/checkout/resend/whatsapp/{commande}', [CommandeController::class, 'resendWhatsApp'])->name('checkout.resend.whatsapp');
// Route::post('/checkout/resend/sms/{commande}', [CommandeController::class, 'resendSMS'])->name('checkout.resend.sms');
// Route::post('/checkout/resend/email/{commande}', [CommandeController::class, 'resendEmail'])->name('checkout.resend.email');


// route favoris

Route::get('/favoris', [FavorisController::class, 'index'])->name('favoris.index');
Route::post('/favoris/toggle/{produit}', [FavorisController::class, 'toggle'])->name('favoris.toggle');
Route::delete('/favoris/{produit}', [FavorisController::class, 'remove'])->name('favoris.remove');
Route::delete('/favoris', [FavorisController::class, 'clear'])->name('favoris.clear');

// Récapitulatif: renvoi via WhatsApp/SMS/Email
Route::post('/checkout/{commande}/resend/whatsapp', [CheckOutController::class, 'resendWhatsApp'])->name('checkout.resend.whatsapp');
Route::post('/checkout/{commande}/resend/sms', [CheckOutController::class, 'resendSMS'])->name('checkout.resend.sms');
Route::post('/checkout/{commande}/resend/email', [CheckOutController::class, 'resendEmail'])->name('checkout.resend.email');
