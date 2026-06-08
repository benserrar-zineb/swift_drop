<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ville;
use Illuminate\Http\Request;

class VilleController extends Controller
{
    public function index()
    {
        $villes = Ville::latest()->get();
        return view('admin.villes.index', compact('villes'));
    }

    public function create()
    {
        return view('admin.villes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'             => 'required|string|max:255',
            'prix_livraison'  => 'required|numeric|min:0',
        ]);

        Ville::create([
            'nom'            => $request->nom,
            'prix_livraison' => $request->prix_livraison,
        ]);

        return redirect()->route('admin.villes.index')
                         ->with('success', 'Ville ajoutée avec succès !');
    }

    public function edit($id)
    {
        $ville = Ville::findOrFail($id);
        return view('admin.villes.edit', compact('ville'));
    }

    public function update(Request $request, $id)
    {
        $ville = Ville::findOrFail($id);

        $request->validate([
            'nom'            => 'required|string|max:255',
            'prix_livraison' => 'required|numeric|min:0',
        ]);

        $ville->update([
            'nom'            => $request->nom,
            'prix_livraison' => $request->prix_livraison,
        ]);

        return redirect()->route('admin.villes.index')
                         ->with('success', 'Ville modifiée avec succès !');
    }

    public function destroy($id)
    {
        $ville = Ville::findOrFail($id);
        $ville->delete();

        return redirect()->route('admin.villes.index')
                         ->with('success', 'Ville supprimée !');
    }
}