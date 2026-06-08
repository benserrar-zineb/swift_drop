<?php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Blacklist;
use Illuminate\Http\Request;

class BlacklistController extends Controller
{
    public function index(Request $request)
    {
        $query = Blacklist::where('commercant_id', auth()->id());

        if ($request->telephone) {
            $query->where('telephone', 'like', '%' . $request->telephone . '%');
        }

        $blacklists = $query->latest()->get();

        return view('commercant.blacklist.index', compact('blacklists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'telephone' => 'required|string',
            'nom'       => 'nullable|string',
            'raison'    => 'nullable|string',
        ]);

        $exists = Blacklist::where('commercant_id', auth()->id())
            ->where('telephone', $request->telephone)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Ce numéro est déjà dans la black list !');
        }

        Blacklist::create([
            'commercant_id' => auth()->id(),
            'telephone'     => $request->telephone,
            'nom'           => $request->nom,
            'raison'        => $request->raison,
        ]);

        return back()->with('success', 'Numéro ajouté à la black list !');
    }

    public function destroy($id)
    {
        Blacklist::where('commercant_id', auth()->id())
            ->findOrFail($id)
            ->delete();

        return back()->with('success', 'Numéro supprimé de la black list !');
    }
}