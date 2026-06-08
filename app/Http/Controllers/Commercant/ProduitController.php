<?php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\ProduitVariante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::where('commercant_id', auth()->id())
            ->with('variantes')
            ->latest()
            ->get();
        return view('commercant.produits.index', compact('produits'));
    }

    public function create()
    {
        return view('commercant.produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix'        => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produits', 'public');
        }

        $produit = Produit::create([
            'commercant_id' => auth()->id(),
            'commande_id'   => null,
            'nom'           => $request->nom,
            'description'   => $request->description,
            'prix'          => $request->prix,
            'stock'         => 0,
            'quantite'      => 0,
            'image'         => $imagePath,
            'actif'         => true,
        ]);

        // Sauvegarder les variantes
        if ($request->has('variantes')) {
            foreach ($request->variantes as $v) {
                if (!empty($v['taille']) || !empty($v['couleur'])) {
                    ProduitVariante::create([
                        'produit_id' => $produit->id,
                        'taille'     => $v['taille'] ?? null,
                        'couleur'    => $v['couleur'] ?? null,
                        'stock'      => $v['stock'] ?? 0,
                    ]);
                }
            }
            // Mettre à jour le stock total
            $produit->update(['stock' => $produit->variantes()->sum('stock')]);
        } else {
            $produit->update(['stock' => $request->stock ?? 0]);
        }

        return redirect()->route('commercant.produits.index')
            ->with('success', 'Produit ajouté avec succès.');
    }

    public function edit($id)
    {
        $produit = Produit::where('commercant_id', auth()->id())
            ->with('variantes')
            ->findOrFail($id);
        return view('commercant.produits.edit', compact('produit'));
    }

    public function update(Request $request, $id)
    {
        $produit = Produit::where('commercant_id', auth()->id())
            ->with('variantes')
            ->findOrFail($id);

        $request->validate([
            'nom'         => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix'        => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $produit->image;
        if ($request->hasFile('image')) {
            if ($produit->image) Storage::disk('public')->delete($produit->image);
            $imagePath = $request->file('image')->store('produits', 'public');
        }

        $produit->update([
            'nom'         => $request->nom,
            'description' => $request->description,
            'prix'        => $request->prix,
            'image'       => $imagePath,
        ]);

        // Mettre à jour les variantes
        if ($request->has('variantes')) {
            $produit->variantes()->delete();
            foreach ($request->variantes as $v) {
                if (!empty($v['taille']) || !empty($v['couleur'])) {
                    ProduitVariante::create([
                        'produit_id' => $produit->id,
                        'taille'     => $v['taille'] ?? null,
                        'couleur'    => $v['couleur'] ?? null,
                        'stock'      => $v['stock'] ?? 0,
                    ]);
                }
            }
            $produit->update(['stock' => $produit->variantes()->sum('stock')]);
        } else {
            $produit->update(['stock' => $request->stock ?? 0]);
        }

        return redirect()->route('commercant.produits.index')
            ->with('success', 'Produit mis à jour.');
    }

    public function destroy($id)
    {
        $produit = Produit::where('commercant_id', auth()->id())->findOrFail($id);
        if ($produit->image) Storage::disk('public')->delete($produit->image);
        $produit->delete();
        return redirect()->route('commercant.produits.index')
            ->with('success', 'Produit supprimé.');
    }
}