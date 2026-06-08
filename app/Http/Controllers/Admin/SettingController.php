<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $depot_nom       = Setting::get('depot_nom', '');
        $depot_adresse   = Setting::get('depot_adresse', '');
        $depot_ville     = Setting::get('depot_ville', '');
        $depot_telephone = Setting::get('depot_telephone', '');

        $company_nom       = Setting::get('company_nom', '');
        $company_adresse   = Setting::get('company_adresse', '');
        $company_telephone = Setting::get('company_telephone', '');
        $company_email     = Setting::get('company_email', '');
        $company_ice       = Setting::get('company_ice', '');
        $company_rib       = Setting::get('company_rib', '');

        return view('admin.settings.index', compact(
            'depot_nom', 'depot_adresse', 'depot_ville', 'depot_telephone',
            'company_nom', 'company_adresse', 'company_telephone',
            'company_email', 'company_ice', 'company_rib'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'depot_nom'       => 'required|string|max:255',
            'depot_adresse'   => 'required|string|max:255',
            'depot_ville'     => 'required|string|max:255',
            'depot_telephone' => 'required|string|max:20',
            'company_nom'     => 'nullable|string|max:255',
            'company_adresse' => 'nullable|string|max:255',
            'company_telephone' => 'nullable|string|max:20',
            'company_email'   => 'nullable|email|max:255',
            'company_ice'     => 'nullable|string|max:50',
            'company_rib'     => 'nullable|string|max:50',
        ]);

        Setting::set('depot_nom',       $request->depot_nom);
        Setting::set('depot_adresse',   $request->depot_adresse);
        Setting::set('depot_ville',     $request->depot_ville);
        Setting::set('depot_telephone', $request->depot_telephone);

        Setting::set('company_nom',       $request->company_nom);
        Setting::set('company_adresse',   $request->company_adresse);
        Setting::set('company_telephone', $request->company_telephone);
        Setting::set('company_email',     $request->company_email);
        Setting::set('company_ice',       $request->company_ice);
        Setting::set('company_rib',       $request->company_rib);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Paramètres enregistrés avec succès.');
    }
}