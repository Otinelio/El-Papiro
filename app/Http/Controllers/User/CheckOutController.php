<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\EmailCommande;
use App\Models\Pub;
use App\Rules\NumeroTelephoneTogolais;
use Illuminate\Http\Request;
use App\Models\Panier;
use App\Models\Commande;
use App\Models\CommandeProduit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Services\TwilioMessenger;

class CheckOutController extends Controller
{
    public function show()
    {
        $items = [];
        $totalPrixPanier = 0;

        if (Auth::check()) {
            $items = Panier::where('user_id', Auth::id())->with('produit')->get();
        } else {
            $sessionId = $this->getOrCreateSessionId();
            $items = Panier::where('session_id', $sessionId)->with('produit')->get();
        }

        $totalPrixPanier = $items->sum(fn($item) => $item->produit->prix * $item->quantite);

        if ($items->isEmpty()) {
            return redirect()->route('panier.index')
                ->with('info', 'Votre panier est vide. Pour pouvoir passer commande, veuillez ajouter des produits.');
        }

        $totalProduitPanier = $items->sum('quantite');
        $totalProduitFavoris = $this->getFavorisTotal();

        $checkoutInfo = session('checkout_info', []);
        $pubs = Pub::where('is_active', true)
            ->where('page', 'checkout')
            ->orderBy('position')
            ->get();

        return view('user.pages.check-out', compact(
            'items',
            'totalPrixPanier',
            'totalProduitPanier',
            'checkoutInfo',
            'pubs',
            'totalProduitFavoris'
        ));
    }

    public function process(Request $request)
    {
        // Récupérer les items du panier
        $items = Auth::check()
            ? Panier::where('user_id', Auth::id())->with('produit')->get()
            : Panier::where('session_id', $this->getOrCreateSessionId())->with('produit')->get();

        if ($items->isEmpty()) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }

        foreach ($items as $item) {
            if (!$item->produit) {
                return redirect()->route('panier.index')
                    ->with('error', 'Un ou plusieurs produits de votre panier ne sont plus disponibles.');
            }
        }

        // Validation du formulaire
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => ['required', 'string', new NumeroTelephoneTogolais()],
            'client_email' => 'nullable|email|max:255',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'pays' => 'required|in:TG',
            'payment_mode' => 'required|in:cinetpay,livraison,boutique',
        ]);

        // Calcul du montant total
        $montantTotal = $items->sum(fn($item) => $item->produit->prix * $item->quantite);

        // Création de la commande
        $commande = Commande::create([
            'utilisateur_id' => Auth::id() ?? null,
            'montant_total' => $montantTotal,
            'statut' => 'en_attente',
            'mode_paiement' => $validated['payment_mode'],
            'nom_client' => $validated['client_name'],
            'telephone_client' => $validated['client_phone'],
            'telephone_whatsapp' => $validated['client_phone'],
            'email_client' => $validated['client_email'] ?? null,
            'adresse' => $validated['adresse'],
            'ville' => $validated['ville'],
            'pays' => $validated['pays'],
            'numero_commande' => 'EP-' . date('Ymd') . '-' . random_int(1000, 9999),
            'jeton_acces' => uniqid('access_', true)
        ]);

        // Sauvegarde des produits commandés et mise à jour du stock
        foreach ($items as $item) {
            CommandeProduit::create([
                'commande_id' => $commande->id,
                'produit_id' => $item->produit_id,
                'prix' => $item->produit->prix,
                'quantite' => $item->quantite,
            ]);

            $item->produit->decrement('quantite_stock', $item->quantite);
        }
        // Dans process()
        foreach ($items as $item) {
            $produit = $item->produit;
            $produit->decrement('quantite_stock', $item->quantite);

            if ($produit->quantite_stock <= 0) {
                $produit->update(['is_active' => false]);
            }
        }

        // Vider le panier
        Auth::check()
            ? Panier::where('user_id', Auth::id())->delete()
            : Panier::where('session_id', $this->getOrCreateSessionId())->delete();

        // Récupérer les produits depuis CommandeProduit pour l'email
        $itemsCommande = $commande->produits()->with('produit')->get();

        // Envoi Email si disponible
        $emailSent = false;
        if ($commande->email_client) {
            try {
                Mail::to($commande->email_client)->send(new EmailCommande($commande, $itemsCommande));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error('Echec envoi email commande ' . $commande->numero_commande . ' : ' . $e->getMessage());
            }
        }
        // Formatage numéro pour Twilio
        $numeroClient = str_replace([' ', '-'], '', $commande->telephone_client);
        $numeroClient = ltrim($numeroClient, '+');
        if (!str_starts_with($numeroClient, '228')) {
            $numeroClient = '228' . $numeroClient;
        }
        $numeroClient = '+' . $numeroClient;

        // Texte détaillé des produits
        $produitsTexte = "";
        foreach ($items as $item) {
            $produitsTexte .= "• {$item->produit->name}\n";
            $produitsTexte .= "  Quantité : {$item->quantite}\n";
            $produitsTexte .= "  Prix unitaire : {$item->produit->prix} FCFA\n";
            $produitsTexte .= "  Sous-total : " . ($item->produit->prix * $item->quantite) . " FCFA\n\n";
        }

        // Préparer données pour Twilio
        $data = [
            'store_name' => 'El Papiro',
            'numero_commande' => $commande->numero_commande,
            'client_name' => $commande->nom_client,
            'client_phone' => $numeroClient,
            'client_email' => $commande->email_client ?? '',
            'adresse' => $commande->adresse,
            'ville' => $commande->ville,
            'pays' => $commande->pays,
            'produits' => $produitsTexte,
            'montant_total' => $commande->montant_total,
            'mode_paiement' => $commande->mode_paiement,
            'resume_link' => route('checkout.resume', $commande->numero_commande)
        ];


        // Envoi WhatsApp/SMS
        try {
            $twilio = new TwilioMessenger();
            $waResult = $twilio->sendOrderSummary($data, $numeroClient);
            $whatsappSent = str_contains($waResult, 'WhatsApp');
            $smsSent = str_contains($waResult, 'SMS');
        } catch (\Throwable $e) {
            Log::error("Erreur Twilio commande {$commande->numero_commande} : {$e->getMessage()}");
        }

        // Sauvegarde dans notification_commandes
        $commande->notification()->updateOrCreate(
            ['commande_id' => $commande->id],
            [
                'whatsapp_sent' => $whatsappSent,
                'whatsapp_sent_at' => $whatsappSent ? now() : null,
                'sms_sent' => $smsSent,
                'sms_sent_at' => $smsSent ? now() : null,
                'email_sent' => $emailSent,
                'email_sent_at' => $emailSent ? now() : null,
            ]
        );

        // Redirection selon le mode de paiement
        return match ($validated['payment_mode']) {
            'cinetpay' => redirect()->route('payement.redirection', $commande->id)
                ->with('email_sent', $emailSent)
                ->with('whatsapp_sent', $whatsappSent)
                ->with('sms_sent', $smsSent),
            'livraison' => redirect()->route('checkout.resume', $commande->numero_commande)
                ->with('email_sent', $emailSent)
                ->with('whatsapp_sent', $whatsappSent)
                ->with('sms_sent', $smsSent)
                ->with('success', 'Votre commande sera livrée. Confirmation envoyée par email et message.'),
            'boutique' => redirect()->route('checkout.resume', $commande->numero_commande)
                ->with('email_sent', $emailSent)
                ->with('whatsapp_sent', $whatsappSent)
                ->with('sms_sent', $smsSent)
                ->with('success', 'Votre commande est prête pour le retrait en boutique. Confirmation envoyée par email et message.'),
        };
    }



    public function resume($numero_commande)
    {
        try {
            $commande = Commande::where('numero_commande', $numero_commande)->firstOrFail();

            if (Auth::check() && $commande->utilisateur_id !== Auth::id()) {
                return redirect()->route('user.index')->with('error', 'Vous n\'êtes pas autorisé à voir cette commande.');
            }

            $items = $commande->produits()->with('produit')->get();

            if ($items->isEmpty()) {
                return redirect()->route('user.index')->with('error', 'Cette commande ne contient aucun produit.');
            }

            $total = $items->sum(fn($item) => $item->prix * $item->quantite);
            $totalProduitPanier0 = $items->sum('quantite');
            $totalProduitFavoris = $this->getFavorisTotal();

            return view('user.pages.checkout.resume', compact(
                'commande',
                'items',
                'total',
                'totalProduitFavoris',
                'totalProduitPanier0'
            ));
        } catch (\Exception $e) {
            Log::error("Erreur lors de l'affichage résumé commande: " . $e->getMessage());
            return redirect()->route('user.index')->with('error', 'Une erreur est survenue lors de la récupération des commandes.');
        }
    }

    public function resendWhatsApp(Commande $commande)
    {
        try {
            if (Auth::check() && $commande->utilisateur_id !== Auth::id()) {
                return back()->with('error', 'Action non autorisée.');
            }

            $items = $commande->produits()->with('produit')->get();
            if ($items->isEmpty()) {
                return back()->with('error', 'Aucun produit pour cette commande.');
            }

            // Formatage numéro comme dans process()
            $numeroClient = str_replace([' ', '-'], '', $commande->telephone_whatsapp ?? $commande->telephone_client);
            $numeroClient = ltrim($numeroClient, '+');
            if (!str_starts_with($numeroClient, '228')) {
                $numeroClient = '228' . $numeroClient;
            }
            $numeroClient = '+' . $numeroClient;

            // Texte détaillé des produits
            $produitsTexte = "";
            foreach ($items as $item) {
                $produitsTexte .= "• {$item->produit->name}\n";
                $produitsTexte .= "  Quantité : {$item->quantite}\n";
                $produitsTexte .= "  Prix unitaire : {$item->produit->prix} FCFA\n";
                $produitsTexte .= "  Sous-total : " . ($item->produit->prix * $item->quantite) . " FCFA\n\n";
            }

            $data = [
                'store_name'      => 'El Papiro',
                'numero_commande' => $commande->numero_commande,
                'client_name'     => $commande->nom_client,
                'client_phone'    => $numeroClient,
                'client_email'    => $commande->email_client ?? '',
                'adresse'         => $commande->adresse,
                'ville'           => $commande->ville,
                'pays'            => $commande->pays,
                'produits'        => $produitsTexte,
                'montant_total'   => $commande->montant_total,
                'mode_paiement'   => $commande->mode_paiement,
                'resume_link'     => route('checkout.resume', $commande->numero_commande),
            ];

            $twilio = new TwilioMessenger();
            $res = $twilio->sendOrderSummary($data, $numeroClient);

            $whatsappSent = $res['whatsapp_sent'] ?? false;
            $smsSent = $res['sms_sent'] ?? false;

            // Mettre à jour notification_commandes
            $commande->notification()->updateOrCreate(
                ['commande_id' => $commande->id],
                [
                    'whatsapp_sent' => $whatsappSent,
                    'whatsapp_sent_at' => $whatsappSent ? now() : null,
                    'sms_sent' => $smsSent,
                    'sms_sent_at' => $smsSent ? now() : null,
                ]
            );

            // if ($whatsappSent) {
            //     return back()->with('success', 'Récapitulatif renvoyé par WhatsApp.');
            // }
            return back()->with('success', 'Récapitulatif renvoyé par WhatsApp.');

            // return back()->with('error', 'Échec envoi WhatsApp. ' . ($res['error'] ?? ''));
        } catch (\Throwable $e) {
            Log::error("Erreur resend WhatsApp: " . $e->getMessage());
            return back()->with('error', 'Impossible de renvoyer via WhatsApp.');
        }
    }

    public function resendSMS(Commande $commande)
    {
        try {
            if (Auth::check() && $commande->utilisateur_id !== Auth::id()) {
                return back()->with('error', 'Action non autorisée.');
            }

            $items = $commande->produits()->with('produit')->get();
            if ($items->isEmpty()) {
                return back()->with('error', 'Aucun produit pour cette commande.');
            }

            // Formatage numéro comme dans process()
            $numeroClient = str_replace([' ', '-'], '', $commande->telephone_client ?? $commande->telephone_whatsapp);
            $numeroClient = ltrim($numeroClient, '+');
            if (!str_starts_with($numeroClient, '228')) {
                $numeroClient = '228' . $numeroClient;
            }
            $numeroClient = '+' . $numeroClient;

            // Texte détaillé des produits
            $produitsTexte = "";
            foreach ($items as $item) {
                $produitsTexte .= "{$item->produit->name} x{$item->quantite} = " . ($item->produit->prix * $item->quantite) . " FCFA\n";
            }

            $message = "Résumé commande #{$commande->numero_commande}\n";
            $message .= $produitsTexte . "\n";
            $message .= "Total : {$commande->montant_total} FCFA";

            $twilio = new TwilioMessenger();
            $res = $twilio->sendSMS($numeroClient, $message);

            $smsSent = $res['sms_sent'] ?? false;

            // Mettre à jour notification_commandes
            $commande->notification()->updateOrCreate(
                ['commande_id' => $commande->id],
                [
                    'sms_sent' => $smsSent,
                    'sms_sent_at' => $smsSent ? now() : null,
                ]
            );

            // if ($smsSent) {
            //     return back()->with('success', 'Récapitulatif renvoyé par SMS.');
            // }
            return back()->with('success', 'Récapitulatif renvoyé par SMS.');

            // return back()->with('error', 'Échec envoi SMS. ' . ($res['error'] ?? ''));
        } catch (\Throwable $e) {
            Log::error("Erreur resend SMS: " . $e->getMessage());
            return back()->with('error', 'Impossible de renvoyer via SMS.');
        }
    }



    public function resendEmail(Commande $commande)
    {
        try {
            if (Auth::check() && $commande->utilisateur_id !== Auth::id()) {
                return back()->with('error', 'Action non autorisée.');
            }

            if (empty($commande->email_client)) {
                return back()->with('error', 'Aucun email pour cette commande.');
            }

            $items = $commande->produits()->with('produit')->get();

            Mail::to($commande->email_client)->send(new EmailCommande($commande, $items));

            return back()->with('success', 'Récapitulatif renvoyé par email.');
        } catch (\Throwable $e) {
            Log::error("Erreur resend Email: " . $e->getMessage());
            return back()->with('error', 'Impossible de renvoyer par email.');
        }
    }
}
