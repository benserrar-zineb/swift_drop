<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Commande;
use App\Models\Ville;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_commandes'   => Commande::count(),
            'en_attente'        => Commande::where('statut', 'en_attente')->count(),
            'en_cours'          => Commande::where('statut', 'en_cours')->count(),
            'livrees'           => Commande::where('statut', 'livree')->count(),
            'annulees'          => Commande::where('statut', 'annulee')->count(),
            'retournees'        => Commande::where('statut', 'retournee')->count(),
            'total_commercants' => User::where('role', 'commercant')->count(),
            'total_livreurs'    => User::where('role', 'livreur')->count(),
            'total_villes'      => Ville::count(),
        ];

        $dernieres_commandes = Commande::with(['commercant', 'livreur', 'ville'])
            ->latest()
            ->take(10)
            ->get();

        $livreurs = User::where('role', 'livreur')->get();

        return view('admin.dashboard', compact('stats', 'dernieres_commandes', 'livreurs'));
    }

    public function commercants()
    {
        $commercants = User::where('role', 'commercant')->latest()->get();
        return view('admin.commercants.index', compact('commercants'));
    }
}