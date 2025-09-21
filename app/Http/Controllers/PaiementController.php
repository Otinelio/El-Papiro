<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(Request $request)
    {
        $query = Paiement::with('commande')->orderBy('created_at', 'desc');

        $keyWord = $request->input('search');

        if ($keyWord) {
            $query->where(function ($q) use ($keyWord) {
                $q->where('montant', 'like', "%{$keyWord}%")
                    ->orWhere('methode', 'like', "%{$keyWord}%")
                    ->orWhere('statut', 'like', "%{$keyWord}%")
                    ->orWhereHas('commande', function ($commandeQuery) use ($keyWord) {
                        $commandeQuery->where('numero_commande', 'like', "%{$keyWord}%");
                    });
            });
        }

        $paiements = $query->paginate(15)->appends(['search' => $keyWord]);

        if (request()->is('staff/*')) {
            return view('staff.paiement.index', compact('paiements', 'keyWord'));
        }
        return view('admin.paiement.index', compact('paiements', 'keyWord'));
    }

    public function valider(Paiement $paiement)
    {
        if ($paiement->statut === 'effectue' || in_array($paiement->commande->statut, ['terminee', 'annulee'])) {
            return back()->with('error', 'Impossible de valider ce paiement.');
        }

        $paiement->update(['statut' => 'effectue']);
        $paiement->commande->update(['statut' => 'terminee']);

        return back()->with('success', 'Paiement validé et commande terminée.');
    }
}
