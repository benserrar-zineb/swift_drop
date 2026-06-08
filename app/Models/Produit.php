<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'commercant_id',
        'commande_id',
        'nom',
        'description',
        'image',
        'prix',
        'stock',
        'quantite',
        'actif',
    ];

    public function commercant()
    {
        return $this->belongsTo(User::class, 'commercant_id');
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function variantes()
    {
        return $this->hasMany(ProduitVariante::class);
    }

    // Stock total = somme des stocks de toutes les variantes
    public function stockTotal()
    {
        if ($this->variantes->count() > 0) {
            return $this->variantes->sum('stock');
        }
        return $this->stock;
    }
}