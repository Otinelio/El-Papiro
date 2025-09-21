<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favori;
use App\Models\Panier;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavorisController extends Controller
{

    // Récupère ou crée un id de session stable (compatible avec le panier)
        // private function getOrCreateSessionId()
        // {
        //     if (session()->has('session_id_custom')) {
        //         return session('session_id_custom');
        //     }
        //     $id = session()->getId() ?: (string) \Illuminate\Support\Str::uuid();
        //     session(['session_id_custom' => $id]);
        //     return $id;
        // }

    // Page /favoris
    public function index()
    {
        if (Auth::check()) {
            $items = Favori::where('user_id', Auth::id())->with('produit')->get();
        } else {
            $sessionId = $this->getOrCreateSessionId();
            $items = Favori::where('session_id', $sessionId)->with('produit')->get();
        }
        $favorisIds = $items->pluck('produit_id')->toArray();
        $totalProduitFavoris = $this->getFavorisTotal();
        $totalProduitPanier = $this->getCartTotal();

        return view('user.pages.favoris', compact('items',  'favorisIds', 'totalProduitFavoris', 'totalProduitPanier'));
    }

    // Toggle : ajoute si absent, supprime si présent
    public function toggle(Produit $produit)
    {
        if (Auth::check()) {
            $fav = Favori::where('user_id', Auth::id())
                         ->where('produit_id', $produit->id)
                         ->first();

            if ($fav) {
                $fav->delete();
                return redirect()->back()->with('success', 'Produit retiré des favoris');
            }

            Favori::create([
                'user_id' => Auth::id(),
                'produit_id' => $produit->id,
            ]);
        } else {
            $sessionId = $this->getOrCreateSessionId();
            $fav = Favori::where('session_id', $sessionId)
                         ->where('produit_id', $produit->id)
                         ->first();

            if ($fav) {
                $fav->delete();
                return redirect()->back()->with('success', 'Produit retiré des favoris');
            }

            Favori::create([
                'session_id' => $sessionId,
                'produit_id' => $produit->id,
            ]);
        }

        return redirect()->back()->with('success', 'Produit mis en favoris');
    }

    // Suppression explicite (méthode DELETE)
    public function remove(Produit $produit)
    {
        if (Auth::check()) {
            Favori::where('user_id', Auth::id())
                  ->where('produit_id', $produit->id)
                  ->delete();
        } else {
            $sessionId = $this->getOrCreateSessionId();
            Favori::where('session_id', $sessionId)
                  ->where('produit_id', $produit->id)
                  ->delete();
        }

        return redirect()->back()->with('success', 'Produit retiré des favoris');
    }

    // Vider tous les favoris de la session
    public function clear()
    {
        if (Auth::check()) {
            Favori::where('user_id', Auth::id())->delete();
        } else {
            $sessionId = $this->getOrCreateSessionId();
            Favori::where('session_id', $sessionId)->delete();
        }

        return redirect()->back()->with('success', 'Favoris vidés');
    }
}
