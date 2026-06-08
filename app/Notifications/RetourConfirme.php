<?php

namespace App\Notifications;

use App\Models\Retour;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RetourConfirme extends Notification
{
    use Queueable;

    public function __construct(public Retour $retour) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'retour_id'   => $this->retour->id,
            'code_retour' => $this->retour->code_retour,
            'commande'    => $this->retour->commande->numero_commande ?? '—',
            'livreur'     => $this->retour->livreur->nom ?? '—',
            'message'     => 'Votre demande de retour ' . $this->retour->code_retour . ' a été confirmée. Un livreur a été affecté pour récupérer votre colis.',
            'type'        => 'retour_confirme',
        ];
    }
}