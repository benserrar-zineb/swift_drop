<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
 
class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $view = match($user->role) {
            'admin'      => 'admin.profil',
            'livreur'    => 'livreur.profil',
            'commercant' => 'commercant.profil',
        };
        return view($view, compact('user'));
    }
 
    public function update(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'nom'           => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'telephone'     => 'nullable|string|max:20',
            'adresse'       => 'nullable|string|max:255',
            'ville'         => 'nullable|string|max:100',
            'nom_banque'    => 'nullable|string|max:100',
            'numero_compte' => 'nullable|string|max:50',
        ]);
        $user->update([
            'nom'           => $request->nom,
            'name'          => $request->nom,
            'email'         => $request->email,
            'telephone'     => $request->telephone,
            'adresse'       => $request->adresse,
            'ville'         => $request->ville,
            'nom_banque'    => $request->nom_banque,
            'numero_compte' => $request->numero_compte,
        ]);
        return back()->with('success', 'Profil mis à jour avec succès !');
    }
 
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);
        $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success_password', 'Mot de passe modifié avec succès !');
    }
}
 