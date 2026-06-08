<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Retour;
use App\Models\User;
use App\Models\Commande;
use App\Models\Setting;
use App\Notifications\StatutCommandeChange;
use Illuminate\Http\Request;

class RetourController extends Controller
{
    
    public function index()
    {
        $retours = Retour::with(['commercant', 'commande', 'livreur', 'ville'])
            ->latest()
            ->get();


        $commandes_refusees = Commande::where('statut', 'refusee')
            ->whereNotIn('id', Retour::pluck('commande_id'))
            ->with(['commercant', 'ville', 'livreur'])
            ->latest()
            ->get();

        return view('admin.retours.index', compact('retours', 'commandes_refusees'));
    }


    public function affecterCommande(Request $request, $id)
    {
        $request->validate(['livreur_id' => 'required|exists:users,id']);

        $commande = Commande::findOrFail($id);

  
        $retour = Retour::create([
            'code_retour'   => 'R' . strtoupper(uniqid()),
            'commercant_id' => $commande->commercant_id,
            'commande_id'   => $commande->id,
            'ville_id'      => $commande->ville_id,
            'livreur_id'    => $request->livreur_id,
            'type'          => 'domicile',
            'nom'           => $commande->nom_client,
            'telephone'     => $commande->telephone_client,
            'adresse'       => $commande->adresse_client,
            'statut'        => 'confirme',
        ]);

        if ($commande->commercant) {
            $commande->commercant->notify(new \App\Notifications\RetourConfirme($retour));
        }

        return redirect()->route('admin.retours.index')
            ->with('success', 'Livreur affecté pour la récupération.');
    }

    public function affecter(Request $request, $id)
    {
        $request->validate([
            'livreur_id' => 'required|exists:users,id',
        ]);

        $retour = Retour::with('commande', 'commercant')->findOrFail($id);

        $retour->update([
            'livreur_id' => $request->livreur_id,
            'statut'     => 'confirme',
        ]);

        $depot_adresse = Setting::get('depot_adresse', 'Dépôt Principal');
        $depot_ville   = Setting::get('depot_ville', '');

        if ($retour->commande) {
            $retour->commande->update([
                'adresse_client' => $depot_adresse . ', ' . $depot_ville,
                'statut'         => 'retournee',
            ]);
        }

        if ($retour->commercant) {
            $retour->commercant->notify(new \App\Notifications\RetourConfirme($retour));
        }

        return redirect()->route('admin.retours.index')
            ->with('success', 'Retour confirmé et livreur affecté.');
    }

    public function retourne($id)
    {
        $retour = Retour::findOrFail($id);
        $retour->update(['statut' => 'retourne']);

        return redirect()->route('admin.retours.index')
            ->with('success', 'Retour complété.');
    }

    public function annuler($id)
    {
        $retour = Retour::findOrFail($id);
        $retour->update(['statut' => 'annule']);

        return redirect()->route('admin.retours.index')
            ->with('success', 'Retour annulé.');
    }
}