<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class StatutCommandeChange extends Notification
{
    protected $commande;
    protected $nouveauStatut;

    public function __construct($commande, $nouveauStatut)
    {
        $this->commande      = $commande;
        $this->nouveauStatut = $nouveauStatut;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $labels = [
            'en_attente' => 'En attente',
            'confirmee'  => 'Confirmée',
            'affectee'   => 'Affectée',
            'ramassee'   => 'Ramassée',
            'en_cours'   => 'En cours de livraison',
            'livree'     => 'Livrée ✅',
            'annulee'    => 'Annulée ❌',
            'refusee'    => 'Refusée',
            'retournee'  => 'Retournée',
        ];

        $label = $labels[$this->nouveauStatut] ?? $this->nouveauStatut;

        return [
            'commande_id'    => $this->commande->id,
            'numero'         => $this->commande->numero_commande,
            'nouveau_statut' => $this->nouveauStatut,
            'message'        => 'La commande ' . $this->commande->numero_commande . ' est maintenant : ' . $label,
        ];
    }
}