<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\EmailCommande;
use App\Models\Commande;
use App\Services\WhatsAppService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CommandeController extends Controller
{
    protected $whatsAppService;
    protected $emailService;

    public function __construct(WhatsAppService $whatsAppService, EmailService $emailService)
    {
        $this->whatsAppService = $whatsAppService;
        $this->emailService = $emailService;
    }

    public function index()
    {
        try {
            $commandes = Commande::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('user.pages.commandes.index', compact('commandes'));
        } catch (\Exception $e) {
            return redirect()->route('user.index')
                ->with('error', 'Une erreur est survenue lors de la récupération des commandes.');
        }
    }

    public function show(Commande $commande)
    {
        try {
            if ($commande->user_id !== Auth::id()) {
                return redirect()->route('user.commandes.index')
                    ->with('error', 'Vous n\'êtes pas autorisé à voir cette commande.');
            }

            $items = $commande->produits()->with('produit')->get();
            $total = $items->sum(function ($item) {
                return $item->prix * $item->quantite;
            });

            // Générer le lien WhatsApp pour le récapitulatif
            $whatsappLink = $this->whatsAppService->generateWhatsAppLink($commande);

            return view('user.pages.commandes.show', compact('commande', 'items', 'total', 'whatsappLink'));
        } catch (\Exception $e) {
            return redirect()->route('user.commandes.index')
                ->with('error', 'Une erreur est survenue lors de l\'affichage de la commande.');
        }
    }

    public function store(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'client_name' => 'required|string|max:255',
                'client_email' => 'required|email',
                'client_phone' => 'required|string',
                'whatsapp_phone' => 'required|string',
                'adresse' => 'required|string',
                'ville' => 'required|string',
                'pays' => 'required|string',
                'mode_paiement' => 'required|in:especes,orange-money,wave,free-money',
                'prix_total' => 'required|numeric|min:0'
            ]);

            // Création de la commande
            $commande = Commande::create([
                'utilisateur_id' => Auth::id(),
                'numero_commande' => uniqid('CMD-'),
                'nom_client' => $validated['client_name'],
                'email_client' => $validated['client_email'],
                'telephone_client' => $validated['client_phone'],
                'telephone_whatsapp' => $validated['whatsapp_phone'],
                'adresse' => $validated['adresse'],
                'ville' => $validated['ville'],
                'pays' => $validated['pays'],
                'mode_paiement' => $validated['mode_paiement'],
                'montant_total' => $validated['prix_total'],
                'statut' => 'en_attente',
                'jeton_acces' => \Str::random(32),
            ]);

            // Génération du lien WhatsApp
            $whatsappLink = $this->whatsAppService->generateWhatsAppLink($commande);


            // Envoi de l'email de confirmation
            Mail::to($validated['client_email'])->send(new EmailCommande($commande));
            // $this->emailService->sendOrderConfirmation($commande);

            // Vider le panier après la commande
            session()->forget('cart');

            return redirect()->route('user.commandes.show', $commande)
                ->with('success', 'Commande créée avec succès !')
                ->with('whatsappLink', $whatsappLink);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de la commande: ' . $e->getMessage());
            return back()
                ->with('error', 'Une erreur est survenue lors de la création de la commande.')
                ->withInput();
        }
    }

    public function adminIndex(Request $request)
    {
        $query = Commande::orderBy('created_at', 'desc');

        $keyWord = $request->input('search');

        if ($keyWord) {
            $query->where(function ($q) use ($keyWord) {
                $q->where('numero_commande', 'like', "%{$keyWord}%")
                    ->orWhere('nom_client', 'like', "%{$keyWord}%")
                    ->orWhere('email_client', 'like', "%{$keyWord}%")
                    ->orWhere('telephone_client', 'like', "%{$keyWord}%")
                    ->orWhere('mode_paiement', 'like', "%{$keyWord}%")
                    ->orWhere('statut', 'like', "%{$keyWord}%");
            });
        }

        $commandes = $query->paginate(10)->appends(['search' => $keyWord]);

        // Détecter si c'est un appel staff ou admin
        if (request()->is('staff/*')) {
            return view("staff.commande.view", compact('commandes', 'keyWord'));
        }

        return view("admin.commande.view", compact('commandes', 'keyWord'));
    }

    public function adminShow(Commande $commande)
    {
        // Récupère les produits associés à la commande, si besoin
        $items = $commande->produits()->with('produit')->get();

        // Détecter si c'est un appel staff ou admin
        if (request()->is('staff/*')) {
            return view('staff.commande.show', compact('commande', 'items'));
        }

        return view('admin.commande.show', compact('commande', 'items'));
    }

    public function adminEdit(Commande $commande)
    {
        // On ne peut pas éditer une commande terminée ou annulée
        if (in_array($commande->statut, ['terminee', 'annulee'])) {
            $route = request()->is('staff/*') ? 'staff.commande.index' : 'commande.index';
            return redirect()->route($route)->with('error', 'Impossible de modifier une commande validée ou annulée.');
        }

        $commande->load('paiements');
        $paiement = $commande->paiements->first();
        $paiementValide = $paiement && $paiement->statut === 'effectue';

        // Détecter si c'est un appel staff ou admin
        if (request()->is('staff/*')) {
            return view('staff.commande.edit', compact('commande', 'paiement', 'paiementValide'));
        }

        return view('admin.commande.edit', compact('commande', 'paiement', 'paiementValide'));
    }

    public function adminUpdate(Request $request, Commande $commande)
    {
        // Blocage si déjà validée ou annulée
        if (in_array($commande->statut, ['terminee', 'annulee'])) {
            return redirect()->route('commande.index')->with('error', 'Impossible de modifier une commande validée ou annulée.');
        }

        $validated = $request->validate([
            'statut' => 'required|in:en_attente,terminee,annulee',
        ]);

        // Si on veut passer la commande à terminée, vérifier le paiement
        if ($validated['statut'] === 'terminee') {
            $paiement = $commande->paiements()->first();
            if (!$paiement || $paiement->statut !== 'effectue') {
                return back()->with('error', 'Le paiement doit être validé avant de valider la commande.');
            }
        }

        $commande->update($validated);

        if (request()->is('staff/*')) {
            return redirect()->route('staff.commande.index')->with('success', 'Commande mise à jour avec succès.');
        }
        return redirect()->route('commande.index')->with('success', 'Commande mise à jour avec succès.');
    }

    public function annuler(Commande $commande)
    {
        if (in_array($commande->statut, ['terminee', 'annulee'])) {
            return redirect()->route('commande.index')->with('error', 'Impossible d\'annuler une commande déjà validée ou annulée.');
        }
        $commande->update(['statut' => 'annulee']);
        return redirect()->route('commande.index')->with('success', 'Commande annulée.');
    }

    public function showPaiementForm(Commande $commande)
    {
        // Blocage si déjà validée ou annulée
        if (in_array($commande->statut, ['terminee', 'annulee'])) {
            $route = request()->is('staff/*') ? 'staff.commande.index' : 'commande.index';
            return redirect()->route($route)->with('error', 'Impossible de valider le paiement pour une commande validée ou annulée.');
        }

        // Détecter si c'est un appel staff ou admin
        if (request()->is('staff/*')) {
            return view('staff.commande.paiement', compact('commande'));
        }

        return view('admin.commande.paiement', compact('commande'));
    }

    public function validerPaiement(Request $request, Commande $commande)
    {
        // Blocage si déjà validée ou annulée
        if (in_array($commande->statut, ['terminee', 'annulee'])) {
            return redirect()->route('commande.index')->with('error', 'Impossible de valider le paiement pour une commande validée ou annulée.');
        }

        $data = $request->validate([
            'montant' => 'required|numeric|min:0',
            'methode' => 'required|string',
            'statut' => 'required|in:effectue,en_attente,echoue',
        ]);

        // Empêcher la création de plusieurs paiements validés
        $paiement = $commande->paiements()->first();
        if ($paiement && $paiement->statut === 'effectue') {
            return redirect()->route('commande.index')->with('error', 'Le paiement a déjà été validé.');
        }

        // Création ou mise à jour du paiement
        if ($paiement) {
            $paiement->update($data);
        } else {
            $paiement = \App\Models\Paiement::create([
                'commande_id' => $commande->id,
                'montant' => $data['montant'],
                'methode' => $data['methode'],
                'statut' => $data['statut'],
            ]);
        }

        // Si le paiement est validé, on valide la commande
        if ($paiement->statut === 'effectue') {
            $commande->update(['statut' => 'terminee']);
        }

        if (request()->is('staff/*')) {
            return redirect()->route('staff.commande.index')->with('success', 'Paiement enregistré et commande validée.');
        }

        return redirect()->route('commande.index')->with('success', 'Paiement enregistré et commande validée.');
    }

    /**
     * Vider l'historique de commandes de l'utilisateur connecté (soft business rule: supprime seulement les commandes en_attente/annulee sans paiements validés).
     */
    public function clear(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return back()->with('error', 'Non autorisé.');
            }

            // Option 1: suppression logique stricte des commandes de l'utilisateur
            // Affiner selon vos règles métiers. Ici, on évite de toucher aux commandes terminées.
            $deleted = Commande::where('utilisateur_id', $userId)
                ->whereIn('statut', ['en_attente', 'annulee'])
                ->delete();

            return back()->with('success', $deleted ? 'Historique vidé.' : 'Aucune commande à supprimer.');
        } catch (\Throwable $e) {
            return back()->with('error', "Impossible de vider l'historique.");
        }
    }

    // public function resendWhatsApp(Commande $commande)
    // {
    //     try {
    //         $numeroClient = '+' . ltrim($commande->telephone_whatsapp, '+');

    //         $items = $commande->produits()->with('produit')->get();
    //         $produitsTexte = "";
    //         foreach ($items as $item) {
    //             $produitsTexte .= "• {$item->produit->name}\n";
    //             $produitsTexte .= "  Quantité : {$item->quantite}\n";
    //             $produitsTexte .= "  Prix unitaire : {$item->prix} FCFA\n";
    //             $produitsTexte .= "  Sous-total : " . ($item->prix * $item->quantite) . " FCFA\n\n";
    //         }

    //         $data = [
    //             'store_name' => 'El Papiro',
    //             'numero_commande' => $commande->numero_commande,
    //             'client_name' => $commande->nom_client,
    //             'client_phone' => $numeroClient,
    //             'client_email' => $commande->email_client ?? '',
    //             'adresse' => $commande->adresse,
    //             'ville' => $commande->ville,
    //             'pays' => $commande->pays,
    //             'produits' => $produitsTexte,
    //             'montant_total' => $commande->montant_total,
    //             'mode_paiement' => $commande->mode_paiement,
    //             'resume_link' => route('checkout.resume', $commande->numero_commande)
    //         ];

    //         $twilio = new \App\Services\TwilioMessenger();
    //         $waResult = $twilio->sendOrderSummary($data, $numeroClient);
    //         $whatsappSent = str_contains($waResult, 'WhatsApp');

    //         $notif = $commande->notification ?? $commande->notification()->create([]);
    //         $notif->update([
    //             'whatsapp_sent' => $whatsappSent,
    //             'status_whatsapp' => $waResult,
    //         ]);

    //         return back()->with('success', 'Récapitulatif renvoyé par WhatsApp.');
    //     } catch (\Exception $e) {
    //         \Log::error('Erreur renvoi WhatsApp: ' . $e->getMessage());
    //         return back()->with('error', 'Impossible de renvoyer le récapitulatif par WhatsApp.');
    //     }
    // }

    // public function resendSMS(Commande $commande)
    // {
    //     try {
    //         $numeroClient = '+' . ltrim($commande->telephone_client, '+');

    //         // Construire le texte du récap
    //         $items = $commande->produits()->with('produit')->get();
    //         $produitsTexte = "";
    //         foreach ($items as $item) {
    //             $produitsTexte .= "• {$item->produit->name} x{$item->quantite} = " . ($item->prix * $item->quantite) . " FCFA\n";
    //         }
    //         $message = "Résumé de commande {$commande->numero_commande}:\n\n" . $produitsTexte;

    //         $twilio = new \App\Services\TwilioMessenger();
    //         // Correction ordre des paramètres: (phone, message)
    //         $smsSid = $twilio->sendSMS($numeroClient, $message);
    //         $smsSent = $smsSid !== false;

    //         $notif = $commande->notification ?? $commande->notification()->create([]);
    //         $notif->update([
    //             'sms_sent' => $smsSent,
    //             'status_sms' => $smsSent ? 'SMS envoyé' : 'Échec SMS',
    //             'sms_sent_at' => $smsSent ? now() : null,
    //         ]);

    //         return back()->with('success', $smsSent ? 'Récapitulatif renvoyé par SMS.' : 'Échec de l\'envoi SMS.');
    //     } catch (\Exception $e) {
    //         \Log::error('Erreur renvoi SMS: ' . $e->getMessage());
    //         return back()->with('error', 'Impossible de renvoyer le récapitulatif par SMS.');
    //     }
    // }

    // public function resendEmail(Commande $commande)
    // {
    //     try {
    //         if (empty($commande->email_client)) {
    //             return back()->with('error', 'Aucun email n\'est enregistré pour cette commande.');
    //         }

    //         $items = $commande->produits()->with('produit')->get();
    //         Mail::to($commande->email_client)->send(new EmailCommande($commande, $items));

    //         // Mettre à jour NotificationCommande
    //         $notif = $commande->notification ?? $commande->notification()->create([]);
    //         $notif->update([
    //             'email_sent' => true,
    //             'email_sent_at' => now(),
    //             'status_email' => 'Email envoyé',
    //         ]);

    //         return back()->with('success', 'Récapitulatif envoyé par email.');
    //     } catch (\Throwable $e) {
    //         \Log::error('Erreur renvoi Email: ' . $e->getMessage());

    //         $notif = $commande->notification ?? $commande->notification()->create([]);
    //         $notif->update([
    //             'email_sent' => false,
    //             'status_email' => 'Échec envoi email',
    //         ]);

    //         return back()->with('error', 'Impossible d\'envoyer le récapitulatif par email.');
    //     }
    // }
}
