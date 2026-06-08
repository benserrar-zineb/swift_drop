<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retour extends Model
{
    protected $fillable = [
        'code_retour',
        'commercant_id',
        'commande_id',
        'ville_id',
        'livreur_id',
        'type',
        'nom',
        'telephone',
        'adresse',
        'note',
        'statut',
    ];

    public static array $statuts = [
        'en_attente' => 'En attente',
        'confirme'   => 'Confirmé',
        'en_cours'   => 'En cours de récupération',
        'au_depot'   => 'Au dépôt',
        'retourne'   => 'Retourné',
        'annule'     => 'Annulé',
    ];

    public static array $badgeColors = [
        'en_attente' => ['bg' => 'rgba(234,179,8,.15)',   'color' => '#d97706'],
        'confirme'   => ['bg' => 'rgba(59,130,246,.15)',  'color' => '#185fa5'],
        'en_cours'   => ['bg' => 'rgba(168,85,247,.15)',  'color' => '#7c3aed'],
        'au_depot'   => ['bg' => 'rgba(240,78,26,.15)',   'color' => '#FF4D00'],
        'retourne'   => ['bg' => 'rgba(34,197,94,.15)',   'color' => '#059669'],
        'annule'     => ['bg' => 'rgba(239,68,68,.15)',   'color' => '#dc2626'],
    ];

    public function commercant()
    {
        return $this->belongsTo(User::class, 'commercant_id');
    }

    public function livreur()
    {
        return $this->belongsTo(User::class, 'livreur_id');
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }
}