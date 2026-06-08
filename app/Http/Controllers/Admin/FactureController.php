<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\User;
use App\Models\Commande;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with('commercant')->latest()->get();
        return view('admin.factures.index', compact('factures'));
    }

    public function generate(Request $request)
    {
        $request->validate(['commercant_id' => 'required|exists:users,id']);
        $commercant = User::findOrFail($request->commercant_id);

        $commandes_livrees = Commande::where('commercant_id', $commercant->id)
            ->where('statut', 'livree')
            ->whereNull('facture_id')
            ->get();

        if ($commandes_livrees->isEmpty()) {
            return redirect()->route('admin.factures.index')
                ->with('error', 'Aucun colis non facturé pour ce commerçant.');
        }

        $montant_total   = $commandes_livrees->sum('montant');
        $frais_livraison = $commandes_livrees->sum('prix_livraison');
        $net_a_payer     = $montant_total - $frais_livraison;

        $facture = Facture::create([
            'numero_facture'  => 'F' . strtoupper(uniqid()),
            'commercant_id'   => $commercant->id,
            'montant_total'   => $montant_total,
            'frais_livraison' => $frais_livraison,
            'frais_packaging' => 0,
            'frais_ramassage' => 0,
            'frais_divers'    => 0,
            'net_a_payer'     => $net_a_payer,
            'nombre_colis'    => $commandes_livrees->count(),
            'colis_livres'    => $commandes_livrees->count(),
            'colis_retournes' => 0,
            'statut'          => 'en_attente',
            'date_facture'    => now(),
        ]);

        Commande::whereIn('id', $commandes_livrees->pluck('id'))
            ->update(['facture_id' => $facture->id]);

        return redirect()->route('admin.factures.index')
            ->with('success', 'Facture générée avec succès !');
    }

    public function updateFrais(Request $request, $id)
    {
        $request->validate([
            'frais_packaging' => 'nullable|numeric|min:0',
            'frais_ramassage' => 'nullable|numeric|min:0',
            'frais_divers'    => 'nullable|numeric|min:0',
        ]);

        $facture = Facture::findOrFail($id);
        $facture->frais_packaging = $request->frais_packaging ?? 0;
        $facture->frais_ramassage = $request->frais_ramassage ?? 0;
        $facture->frais_divers    = $request->frais_divers ?? 0;
        $facture->net_a_payer     = $facture->montant_total
            - $facture->frais_livraison
            - $facture->frais_packaging
            - $facture->frais_ramassage
            - $facture->frais_divers;
        $facture->save();

        return redirect()->route('admin.factures.index')
            ->with('success', 'Frais mis à jour.');
    }

    public function payer($id)
    {
        $facture = Facture::findOrFail($id);
        $facture->update(['statut' => 'payee']);
        return redirect()->route('admin.factures.index')
            ->with('success', 'Facture marquée comme payée.');
    }

    public function destroy($id)
    {
        $facture = Facture::findOrFail($id);
        Commande::where('facture_id', $facture->id)->update(['facture_id' => null]);
        $facture->delete();
        return redirect()->route('admin.factures.index')
            ->with('success', 'Facture supprimée.');
    }
}