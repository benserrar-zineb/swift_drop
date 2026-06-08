<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriqueStatut extends Model
{
    protected $fillable = [
        'commande_id', 'user_id',
        'ancien_statut', 'nouveau_statut', 'commentaire'
    ];

    public function commande() {
        return $this->belongsTo(Commande::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}