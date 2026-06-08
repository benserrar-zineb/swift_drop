<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'numero_commande', 'commercant_id', 'livreur_id', 'ville_id',
        'facture_id',
        'nom_client', 'telephone_client', 'adresse_client',
        'description_colis', 'montant', 'prix_livraison', 'total',
        'statut', 'remarque'
    ];

    public function commercant() {
        return $this->belongsTo(User::class, 'commercant_id');
    }

    public function livreur() {
        return $this->belongsTo(User::class, 'livreur_id');
    }

    public function ville() {
        return $this->belongsTo(Ville::class);
    }

    public function historique() {
        return $this->hasMany(HistoriqueStatut::class);
    }

    public function produits() {
        return $this->hasMany(Produit::class);
    }

    public function facture() {
        return $this->belongsTo(Facture::class, 'facture_id');
    }

    public function retours() {
        return $this->hasMany(Retour::class);
    }
}