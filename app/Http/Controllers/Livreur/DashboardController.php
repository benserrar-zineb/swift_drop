<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\User;
use App\Notifications\StatutCommandeChange;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $livreurId = auth()->id();
        $stats = [
            'total'    => Commande::where('livreur_id', $livreurId)->count(),
            'en_cours' => Commande::where('livreur_id', $livreurId)->where('statut', 'en_cours')->count(),
            'livrees'  => Commande::where('livreur_id', $livreurId)->where('statut', 'livree')->count(),
            'refusees' => Commande::where('livreur_id', $livreurId)->where('statut', 'refusee')->count(),
            'gains'    => Commande::where('livreur_id', $livreurId)->where('statut', 'livree')->sum('prix_livraison'),
        ];
        $commandes = Commande::where('livreur_id', $livreurId)->with('ville')->latest()->take(5)->get();
        return view('livreur.dashboard', compact('stats', 'commandes'));
    }

    public function commandes()
    {
        $commandes = Commande::where('livreur_id', auth()->id())->with('ville')->latest()->get();
        return view('livreur.commandes.index', compact('commandes'));
    }

    public function changerStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:ramassee,en_cours,livree,refusee,retournee',
        ]);

        $commande = Commande::where('livreur_id', auth()->id())
            ->with(['commercant', 'ville'])
            ->findOrFail($id);

        $commande->update(['statut' => $request->statut]);
        $commande->refresh();
        $commande->load(['commercant', 'ville']);

        if ($commande->commercant) {
            $commande->commercant->notify(new StatutCommandeChange($commande, $request->statut));
        }

        User::where('role', 'admin')->get()
            ->each(function ($admin) use ($commande, $request) {
                $admin->notify(new StatutCommandeChange($commande, $request->statut));
            });

        return back()->with('success', 'Statut mis a jour !');
    }

    public function show($id)
    {
        $commande = Commande::where('livreur_id', auth()->id())->with('ville', 'commercant')->findOrFail($id);
        return view('livreur.commandes.show', compact('commande'));
    }

    public function historique()
    {
        $commandes = Commande::where('livreur_id', auth()->id())->where('statut', 'livree')->with('ville')->latest()->get();
        return view('livreur.historique', compact('commandes'));
    }

    public function gains()
    {
        $commandes = Commande::where('livreur_id', auth()->id())->where('statut', 'livree')->with('ville')->latest()->get();
        $total = $commandes->sum('prix_livraison');
        return view('livreur.gains', compact('commandes', 'total'));
    }

    public function retours()
    {
        $retours = \App\Models\Retour::where('livreur_id', auth()->id())->with(['commande', 'ville'])->latest()->get();
        $depot_nom       = \App\Models\Setting::get('depot_nom', 'Depot Principal');
        $depot_adresse   = \App\Models\Setting::get('depot_adresse', '--');
        $depot_ville     = \App\Models\Setting::get('depot_ville', '');
        $depot_telephone = \App\Models\Setting::get('depot_telephone', '--');
        return view('livreur.retours', compact('retours', 'depot_nom', 'depot_adresse', 'depot_ville', 'depot_telephone'));
    }

    public function retourEnCours($id)
    {
        $retour = \App\Models\Retour::where('livreur_id', auth()->id())->findOrFail($id);
        $retour->update(['statut' => 'en_cours']);
        return back()->with('success', 'Statut mis a jour : En cours de recuperation.');
    }

    public function retourAuDepot($id)
    {
        $retour = \App\Models\Retour::where('livreur_id', auth()->id())->with('commercant')->findOrFail($id);
        $retour->update(['statut' => 'au_depot']);
        if ($retour->commercant) {
            $retour->commercant->notify(new \App\Notifications\ColisAuDepot($retour));
        }
        return back()->with('success', 'Colis marque comme depose au depot.');
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->latest()->get();
        return view('livreur.notifications', compact('notifications'));
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Toutes les notifications marquees comme lues.');
    }
}