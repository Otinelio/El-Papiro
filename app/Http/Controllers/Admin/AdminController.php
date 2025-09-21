<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.produit.index');
    }

    public function getNotifications()
    {
        $notifications = [
            'nouvelles_commandes' => Commande::where('statut', 'en_attente')
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'commandes_en_attente' => Commande::where('statut', 'en_attente')
                ->where('created_at', '<', now()->subDays(7))
                ->count(),
            'total_en_attente' => Commande::where('statut', 'en_attente')->count()
        ];

        return response()->json($notifications);
    }
}
