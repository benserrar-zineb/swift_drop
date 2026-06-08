<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduitVariante extends Model
{
    protected $fillable = [
        'produit_id',
        'taille',
        'couleur',
        'stock',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}