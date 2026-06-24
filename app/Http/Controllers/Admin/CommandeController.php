<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\User;
use App\Notifications\CommandeAffectee;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['commercant', 'livreur', 'ville'])
            ->latest()
            ->get();
        $livreurs = User::where('role', 'livreur')->get();
        return view('admin.commandes.index', compact('commandes', 'livreurs'));
    }

    public function show($id)
    {
        $commande = Commande::with(['commercant', 'livreur', 'ville'])
            ->findOrFail($id);
        $livreurs = User::where('role', 'livreur')->get();
        return view('admin.commandes.show', compact('commande', 'livreurs'));
    }

    public function affecter(Request $request, $id)
    {
        $request->validate([
            'livreur_id' => 'required|exists:users,id',
        ]);

        $commande = Commande::with(['ville', 'commercant'])->findOrFail($id);

        $commande->update([
            'livreur_id' => $request->livreur_id,
            'statut'     => 'affectee',
        ]);

        $commande->refresh();
        $commande->load(['ville', 'commercant']);

        $livreur = User::findOrFail($request->livreur_id);
        $livreur->notify(new CommandeAffectee($commande));

        return redirect()->route('admin.commandes.show', $id)
                         ->with('success', 'Commande affectée avec succès !');
    }

    public function supprimer($id)
    {
        $commande = Commande::findOrFail($id);

        if (in_array($commande->statut, ['livree', 'facturee'])) {
            return redirect()->route('admin.commandes.index')
                ->with('error', 'Impossible de supprimer une commande livrée ou facturée.');
        }

        \App\Models\Produit::where('commande_id', $commande->id)->update(['commande_id' => null]);
        \App\Models\Ramassage::where('commande_id', $commande->id)->delete();

        $commande->delete();

        return redirect()->route('admin.commandes.index')
            ->with('success', 'Commande supprimée avec succès !');
    }
}