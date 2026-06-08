<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    protected $fillable = ['nom', 'prix_livraison'];

    public function commandes() {
        return $this->hasMany(Commande::class);
    }
}