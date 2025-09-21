<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUtilisateursController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')
            ->withCount('commandes')
            ->orderBy('created_at', 'desc');

        $keyWord = $request->input('search');

        if ($keyWord) {
            $query->where(function ($q) use ($keyWord) {
                $q->where('name', 'like', "%{$keyWord}%")
                    ->orWhere('email', 'like', "%{$keyWord}%")
                    ->orWhere('phone', 'like', "%{$keyWord}%");
            });
        }

        $utilisateurs = $query->paginate(15)->appends(['search' => $keyWord]);

        return view('admin.utilisateurs.view', compact('utilisateurs', 'keyWord'));
    }

    public function show(User $user)
    {
        $user->load(['commandes' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);

        return view('admin.utilisateurs.show', compact('user'));
    }

    public function ban(Request $request, User $user)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $user->ban($request->reason);

        return redirect()->back()->with('success', 'Utilisateur banni avec succès');
    }

    public function unban(User $user)
    {
        $user->unban();

        return redirect()->back()->with('success', 'Utilisateur débanni avec succès');
    }

    public function destroy(User $user)
    {
        // Empêcher la suppression des comptes admin et staff
        if (in_array($user->role, ['admin', 'staff'])) {
            return redirect()->back()->with('error', 'Impossible de supprimer un compte administrateur ou staff');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès');
    }

    public function search(Request $request)
    {
        $query = $request->get('search');

        $utilisateurs = User::where('role', 'user')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%");
            })
            ->withCount('commandes')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.utilisateurs.view', compact('utilisateurs', 'query'));
    }
}
