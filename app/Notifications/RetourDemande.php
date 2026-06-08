<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use App\Models\Retour;

class RetourDemande extends Notification
{
    protected $retour;

    public function __construct(Retour $retour)
    {
        $this->retour = $retour;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message'     => 'Nouvelle demande de retour pour la commande ' . $this->retour->commande->numero_commande,
            'commande_id' => $this->retour->commande_id,
            'retour_id'   => $this->retour->id,
            'type'        => $this->retour->type,
            'code_retour' => $this->retour->code_retour,
        ];
    }
}