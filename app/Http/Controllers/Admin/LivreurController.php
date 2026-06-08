<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class LivreurController extends Controller
{
    public function index()
    {
        $livreurs = User::where('role', 'livreur')->latest()->get();
        return view('admin.livreurs.index', compact('livreurs'));
    }

    public function create()
    {
        return view('admin.livreurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'telephone' => 'required|string',
            'password'  => 'required|min:6',
        ]);

        User::create([
            'nom'       => $request->nom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'password'  => bcrypt($request->password),
            'role'      => 'livreur',
        ]);

        return redirect()->route('admin.livreurs.index')
                         ->with('success', 'Livreur ajouté avec succès !');
    }

    public function edit($id)
    {
        $livreur = User::findOrFail($id);
        return view('admin.livreurs.edit', compact('livreur'));
    }

    public function update(Request $request, $id)
    {
        $livreur = User::findOrFail($id);

        $request->validate([
            'nom'       => 'required|string|max:255',
            'telephone' => 'required|string',
        ]);

        $livreur->update([
            'nom'       => $request->nom,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('admin.livreurs.index')
                         ->with('success', 'Livreur modifié avec succès !');
    }

    public function destroy($id)
{
    $livreur = User::findOrFail($id);
    
    $nbLivreur = \App\Models\Commande::where('livreur_id', $id)->count();
   
    $nbCommercant = \App\Models\Commande::where('commercant_id', $id)->count();
    
    if ($nbLivreur > 0 || $nbCommercant > 0) {
        return redirect()->route('admin.livreurs.index')
            ->with('error', 'Impossible de supprimer ce livreur car il a des commandes associées.');
    }
    
    $livreur->delete();
    
    return redirect()->route('admin.livreurs.index')
        ->with('success', 'Livreur supprimé avec succès.');
}
}