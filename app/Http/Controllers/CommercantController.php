<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Commande;
use App\Models\Ville;
use App\Notifications\StatutCommandeChange;
use App\Notifications\CommandeAnnulee;

class CommercantController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $user = Auth::user();
        $id   = $user->id;

        $total      = Commande::where('commercant_id', $id)->count();
        $attente    = Commande::where('commercant_id', $id)->where('statut', 'en_attente')->count();
        $livrees    = Commande::where('commercant_id', $id)->where('statut', 'livree')->count();
        $annulees   = Commande::where('commercant_id', $id)->where('statut', 'annulee')->count();
        $refusees   = Commande::where('commercant_id', $id)->where('statut', 'refusee')->count();
        $retournees = Commande::where('commercant_id', $id)->where('statut', 'retournee')->count();
        $en_cours   = Commande::where('commercant_id', $id)->whereIn('statut', ['affectee','ramassee','en_cours'])->count();

        // Dernières commandes
        $dernieres = Commande::where('commercant_id', $id)
            ->with('ville')
            ->latest()
            ->limit(5)
            ->get();

        // Données graphe 12 derniers mois
        $mois = collect(range(11, 0))->map(function($i) use ($id) {
            $date = now()->subMonths($i);
            return [
                'label'     => $date->locale('fr')->isoFormat('MMM'),
                'livrees'   => Commande::where('commercant_id', $id)->where('statut', 'livree')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
                'en_cours'  => Commande::where('commercant_id', $id)->whereIn('statut', ['affectee','ramassee','en_cours'])->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
                'retournees'=> Commande::where('commercant_id', $id)->where('statut', 'retournee')->whereYear('created_at', $date->year)->whereMonth('created_at', $date->month)->count(),
            ];
        });

        return view('commercant.dashboard', compact(
            'total', 'attente', 'livrees', 'annulees',
            'refusees', 'retournees', 'en_cours',
            'dernieres', 'mois'
        ));
    }

    // Liste des commandes
    public function index()
    {
        $commandes = Commande::where('commercant_id', Auth::id())
                ->with(['ville', 'produits'])
                ->orderBy('created_at', 'desc')
                ->get();
        return view('commercant.commandes.index', compact('commandes'));
    }

    // Formulaire création
    public function create()
    {
        $villes   = Ville::all();
        $produits = \App\Models\Produit::where('commercant_id', auth()->id())
            ->where('actif', 1)
            ->whereNull('commande_id')
            ->with('variantes')
            ->get(['id', 'nom', 'prix', 'stock']);
        $blacklist = \App\Models\Blacklist::where('commercant_id', auth()->id())
            ->pluck('telephone')
            ->toArray();
        return view('commercant.commandes.create', compact('villes', 'produits', 'blacklist'));
    }

    // Enregistrer commande
    public function store(Request $request)
    {
        $request->validate([
            'nom_client'       => 'required',
            'telephone_client' => 'required',
            'adresse_client'   => 'required',
            'ville_id'         => 'required',
            'montant'          => 'required|numeric',
        ]);

        $ville  = Ville::findOrFail($request->ville_id);
        $numero = 'CMD' . strtoupper(uniqid());

        $commande = Commande::create([
            'numero_commande'   => $numero,
            'commercant_id'     => Auth::id(),
            'ville_id'          => $request->ville_id,
            'nom_client'        => $request->nom_client,
            'telephone_client'  => $request->telephone_client,
            'adresse_client'    => $request->adresse_client,
            'description_colis' => $request->description_colis,
            'montant'           => $request->montant,
            'prix_livraison'    => $ville->prix_livraison,
            'total'             => $request->montant + $ville->prix_livraison,
            'remarque'          => $request->remarque,
            'statut'            => 'en_attente',
        ]);

        Auth::user()->notify(new StatutCommandeChange($commande, 'en_attente'));

        if ($request->has('produits')) {
            foreach ($request->produits as $index => $produit) {
                if (!empty($produit['produit_id'])) {
                    $quantite = $produit['quantite'] ?? 1;

                    // Décrémenter le stock de la variante
                    if (!empty($produit['variante_id'])) {
                        $variante = \App\Models\ProduitVariante::find($produit['variante_id']);
                        if ($variante) {
                            $variante->decrement('stock', $quantite);
                            // Mettre à jour stock total du produit
                            $variante->produit->update([
                                'stock' => $variante->produit->variantes()->sum('stock')
                            ]);
                        }
                    } else {
                        // Décrémenter stock global
                        $produitModel = \App\Models\Produit::find($produit['produit_id']);
                        if ($produitModel) {
                            $produitModel->decrement('stock', $quantite);
                        }
                    }

                    // Lier le produit à la commande
                    $commande->produits()->create([
                        'commercant_id' => Auth::id(),
                        'nom'           => $produit['produit_id'],
                        'quantite'      => $quantite,
                    ]);
                }
            }
        }

        return redirect('/commercant/commandes')->with('success', 'Commande créée avec succès !');
    }

    // Formulaire modification
    public function edit($id)
    {
        $commande = Commande::where('commercant_id', Auth::id())->findOrFail($id);
        $villes   = Ville::all();
        return view('commercant.commandes.edit', compact('commande', 'villes'));
    }

    // Enregistrer modification
    public function update(Request $request, $id)
    {
        $commande = Commande::where('commercant_id', Auth::id())->findOrFail($id);

        if ($commande->statut === 'livree') {
            return back()->withErrors(['error' => 'Impossible de modifier une commande livrée.']);
        }

        $ville = Ville::findOrFail($request->ville_id);

        $commande->update([
            'telephone_client' => $request->telephone_client,
            'adresse_client'   => $request->adresse_client,
            'ville_id'         => $request->ville_id,
            'montant'          => $request->montant,
            'prix_livraison'   => $ville->prix_livraison,
            'total'            => $request->montant + $ville->prix_livraison,
            'remarque'         => $request->remarque,
        ]);

        Auth::user()->notify(new StatutCommandeChange($commande, $commande->statut));

        return redirect('/commercant/commandes')->with('success', 'Commande modifiée avec succès !');
    }

    // Annuler commande
    public function annuler($id)
    {
        $commande = Commande::where('commercant_id', Auth::id())->findOrFail($id);

        if (!in_array($commande->statut, ['en_attente', 'confirmee', 'affectee', 'ramassee'])) {
            return back()->withErrors(['error' => 'Impossible d\'annuler cette commande.']);
        }

        $commande->update(['statut' => 'annulee']);

        // Notifier le commerçant lui-même
        Auth::user()->notify(new StatutCommandeChange($commande, 'annulee'));

        // Notifier le livreur si la commande lui était affectée
        if ($commande->livreur) {
            $commande->livreur->notify(new CommandeAnnulee($commande));
        }

        return redirect('/commercant/commandes')->with('success', 'Commande annulée.');
    }

    // Supprimer commande
    public function supprimer($id)
    {
        $commande = Commande::where('commercant_id', Auth::id())->findOrFail($id);

        if (in_array($commande->statut, ['livree', 'en_cours', 'affectee'])) {
            return redirect('/commercant/commandes')->with('error', 'Impossible de supprimer cette commande.');
        }

        $commande->produits()->delete();
        $commande->delete();

        return redirect('/commercant/commandes')->with('success', 'Commande supprimée avec succès !');
    }

    // Suivi commande
    public function suivi($id)
    {
        $commande = Commande::where('commercant_id', Auth::id())
                        ->with(['ville', 'livreur', 'historique.user'])
                        ->findOrFail($id);
        return view('commercant.commandes.suivi', compact('commande'));
    }

    // Page notifications
    public function notifications()
    {
        $notifications = Auth::user()->notifications()->latest()->get();
        Auth::user()->unreadNotifications->markAsRead();
        return view('commercant.notifications', compact('notifications'));
    }

    // Marquer toutes comme lues
    public function marquerLues()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Notifications marquées comme lues.');
    }
    public function marquerToutesLues()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    }
}