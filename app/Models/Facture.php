<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero_facture',
        'commercant_id',
        'montant_total',
        'frais_livraison',
        'frais_packaging',
        'frais_ramassage',
        'frais_divers',
        'net_a_payer',
        'nombre_colis',
        'colis_livres',
        'colis_retournes',
        'statut',
        'date_facture',
    ];

    protected $casts = [
        'date_facture' => 'date',
    ];

    public function commercant()
    {
        return $this->belongsTo(User::class, 'commercant_id');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'facture_id');
    }

    public function recalculerNet()
    {
        $this->net_a_payer = $this->montant_total
            - $this->frais_livraison
            - $this->frais_packaging
            - $this->frais_ramassage
            - $this->frais_divers;
        $this->save();
    }
}