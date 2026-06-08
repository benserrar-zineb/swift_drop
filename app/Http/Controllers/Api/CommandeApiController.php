<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Ville;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommandeApiController extends Controller
{
    public function store(Request $request)
    {
        $validator = validator($request->all(), [
            'nom_client'    => 'required|string',
            'telephone'     => 'required|string',
            'adresse'       => 'required|string',
            'ville_id'      => 'required|exists:villes,id',
            'montant'       => 'required|numeric',
            'note'          => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $commercant = $request->attributes->get('commercant');
        $ville = Ville::find($request->ville_id);

        $commande = Commande::create([
            'numero_commande' => 'CMD' . strtoupper(Str::random(12)),
            'commercant_id'   => $commercant->id,
            'nom_client'      => $request->nom_client,
            'telephone'       => $request->telephone,
            'adresse'         => $request->adresse,
            'ville_id'        => $request->ville_id,
            'montant'         => $request->montant,
            'prix_livraison'  => $ville->prix ?? 0,
            'note'            => $request->note,
            'statut'          => 'en_attente',
        ]);

        return response()->json([
            'success'         => true,
            'message'         => 'Commande créée avec succès !',
            'numero_commande' => $commande->numero_commande,
            'statut'          => $commande->statut,
        ], 201);
    }
    public function show(Request $request, $numero)
    {
        $commercant = $request->attributes->get('commercant');

        $commande = Commande::where('commercant_id', $commercant->id)
            ->where('numero_commande', $numero)
            ->with('ville')
            ->first();

        if (!$commande) {
            return response()->json([
                'success' => false,
                'message' => 'Commande introuvable.'
            ], 404);
        }

        return response()->json([
            'success'         => true,
            'numero_commande' => $commande->numero_commande,
            'nom_client'      => $commande->nom_client,
            'telephone'       => $commande->telephone,
            'ville'           => $commande->ville->nom ?? '—',
            'montant'         => $commande->montant,
            'statut'          => $commande->statut,
            'created_at'      => $commande->created_at->format('d/m/Y'),
        ]);
    }

    public function villes()
    {
        $villes = Ville::select('id', 'nom', 'prix')->get();

        return response()->json([
            'success' => true,
            'villes'  => $villes
        ]);
    }
}