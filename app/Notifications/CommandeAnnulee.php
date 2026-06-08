<?php

namespace App\Notifications;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CommandeAnnulee extends Notification
{
    use Queueable;

    public function __construct(public Commande $commande) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'commande_id' => $this->commande->id,
            'reference'   => $this->commande->numero_commande,
            'client_nom'  => $this->commande->nom_client,
            'ville'       => $this->commande->ville?->nom ?? '—',
            'message'     => 'La commande ' . $this->commande->numero_commande . ' a été annulée par le commerçant.',
        ];
    }
}