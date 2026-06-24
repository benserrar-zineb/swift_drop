<?php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Ramassage;
use App\Models\Ville;
use App\Models\User;
use App\Models\Commande;
use App\Notifications\RamassageDemande;
use Illuminate\Http\Request;

class RamassageController extends Controller
{
    public function create()
    {
        $villes = Ville::all();
        $commandes = Commande::where('commercant_id', auth()->id())
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->with('ville')
            ->get();
        return view('commercant.ramassages.create', compact('villes', 'commandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commande_id'    => 'required|exists:commandes,id',
            'adresse'        => 'required|string',
            'ville_id'       => 'required|exists:villes,id',
            'date_souhaitee' => 'required|date|after_or_equal:today',
            'remarque'       => 'nullable|string',
        ]);

        $ramassage = Ramassage::create([
            'commercant_id'  => auth()->id(),
            'commande_id'    => $request->commande_id,
            'adresse'        => $request->adresse,
            'ville_id'       => $request->ville_id,
            'date_souhaitee' => $request->date_souhaitee,
            'remarque'       => $request->remarque,
            'statut'         => 'en_attente',
        ]);

        Commande::where('id', $request->commande_id)
            ->update(['statut' => 'ramassee']);

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new RamassageDemande($ramassage->load(['ville', 'commercant'])));
        }

        $livreurs = User::where('role', 'livreur')->get();
        foreach ($livreurs as $livreur) {
            $livreur->notify(new RamassageDemande($ramassage->load(['ville', 'commercant'])));
        }

        return redirect()->route('commercant.ramassages.index')
                         ->with('success', 'Demande de ramassage envoyée ! Les livreurs ont été notifiés.');
    }

    public function index()
    {
        $ramassages = Ramassage::with(['ville', 'livreur', 'commande'])
            ->where('commercant_id', auth()->id())
            ->latest()
            ->get();

        return view('commercant.ramassages.index', compact('ramassages'));
    }
}