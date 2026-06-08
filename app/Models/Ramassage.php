<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ramassage extends Model
{
    protected $fillable = [
        'commercant_id',
        'livreur_id',
        'commande_id',
        'adresse',
        'ville_id',
        'date_souhaitee',
        'remarque',
        'statut',
    ];

    public function commercant()
    {
        return $this->belongsTo(User::class, 'commercant_id');
    }

    public function livreur()
    {
        return $this->belongsTo(User::class, 'livreur_id');
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }
}