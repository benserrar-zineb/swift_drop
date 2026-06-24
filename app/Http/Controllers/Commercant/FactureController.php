<?php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Commande;
use App\Models\Ramassage;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::where('commercant_id', auth()->id())
            ->with(['commandes.ville'])
            ->latest()
            ->get();
        return view('commercant.factures.index', compact('factures'));
    }

    public function show($id)
    {
        $facture = Facture::where('commercant_id', auth()->id())
            ->findOrFail($id);

        $commandes_livrees = Commande::where('commercant_id', auth()->id())
            ->where('statut', 'livree')
            ->with('ville')
            ->get();

        $commandes_refusees = Commande::where('commercant_id', auth()->id())
            ->where('statut', 'refusee')->count();

        $commandes_annulees = Commande::where('commercant_id', auth()->id())
            ->where('statut', 'annulee')->count();

        return view('commercant.factures.show', compact(
            'facture', 'commandes_livrees',
            'commandes_refusees', 'commandes_annulees'
        ));
    }

    public function nonFactures()
    {
        $commandes = Commande::where('commercant_id', auth()->id())
            ->where('statut', 'livree')
            ->with('ville')
            ->latest()
            ->get();

        return view('commercant.factures.non_factures', compact('commandes'));
    }
    public function pdf($id)
    {
        $facture = Facture::where('commercant_id', auth()->id())->findOrFail($id);
        $commandes_livrees = $facture->commandes()->whereIn('statut', ['livree'])->get();

        $pdf = Pdf::loadView('commercant.factures.pdf', compact('facture', 'commandes_livrees'));
        return $pdf->download('facture-' . $facture->numero_facture . '.pdf');
    }
}