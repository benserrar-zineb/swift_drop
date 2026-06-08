<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Commande;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    public function createCommercant()
    {
        return view('admin.commercants.create');
    }

    public function storeCommercant(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'password'  => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'password'  => Hash::make($request->password),
            'role'      => 'commercant',
        ]);

        return redirect()->route('admin.commercants.index')
            ->with('success', 'Commerçant créé avec succès.');
    }

    public function editCommercant($id)
    {
        $commercant = User::where('role', 'commercant')->findOrFail($id);
        return view('admin.commercants.edit', compact('commercant'));
    }

    public function updateCommercant(Request $request, $id)
    {
        $commercant = User::where('role', 'commercant')->findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $id,
            'telephone' => 'nullable|string|max:20',
            'password'  => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'telephone' => $request->telephone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $commercant->update($data);

        return redirect()->route('admin.commercants.index')
            ->with('success', 'Commerçant modifié avec succès.');
    }

   public function destroyCommercant($id)
    {
        $commercant = User::where('role', 'commercant')->findOrFail($id);
        $commercant->delete();

        return redirect()->route('admin.commercants.index')
            ->with('success', 'Commerçant supprimé avec succès.');
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->paginate(20);
        auth()->user()->unreadNotifications->markAsRead();

        return view('admin.notifications', compact('notifications'));
    }
}