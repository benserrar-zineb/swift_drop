<?php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Retour;
use App\Models\Commande;
use App\Models\Ville;
use App\Models\User;
use App\Notifications\RetourDemande;
use Illuminate\Http\Request;

class RetourController extends Controller
{
    public function create()
    {
        $villes = Ville::all();
        $commandes = Commande::where('commercant_id', auth()->id())
            ->whereIn('statut', ['annulee', 'refusee'])
            ->with('ville')
            ->get();
        return view('commercant.retours.create', compact('villes', 'commandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commande_id' => 'required|exists:commandes,id',
            'note'        => 'nullable|string',
        ]);

        $commande = Commande::findOrFail($request->commande_id);

        $retour = Retour::create([
            'code_retour'   => 'R' . strtoupper(uniqid()),
            'commercant_id' => auth()->id(),
            'commande_id'   => $request->commande_id,
            'ville_id'      => $commande->ville_id,
            'type'          => 'domicile',
            'nom'           => $commande->nom_client,
            'telephone'     => $commande->telephone_client,
            'adresse'       => $commande->adresse_client,
            'note'          => $request->note,
            'statut'        => 'en_attente',
        ]);

        // Envoyer notification à l'admin
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $admin->notify(new RetourDemande($retour));
        }

        return redirect()->route('commercant.retours.index')
                         ->with('success', 'Demande de retour envoyée !');
    }

    public function index()
    {
        $retours = Retour::with(['commande', 'ville'])
            ->where('commercant_id', auth()->id())
            ->latest()
            ->get();

        return view('commercant.retours.index', compact('retours'));
    }
}