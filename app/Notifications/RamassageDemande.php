<?php

namespace App\Notifications;

use App\Models\Ramassage;
use Illuminate\Notifications\Notification;

class RamassageDemande extends Notification
{
    protected $ramassage;

    public function __construct($ramassage)
    {
        $this->ramassage = $ramassage;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type'          => 'ramassage',
            'ramassage_id'  => $this->ramassage->id,
            'commande_id'   => $this->ramassage->commande_id,
            'adresse'       => $this->ramassage->adresse,
            'ville'         => $this->ramassage->ville?->nom ?? '—',
            'date_souhaitee'=> $this->ramassage->date_souhaitee,
            'commercant'    => $this->ramassage->commercant?->nom ?? '—',
            'message'       => 'Nouvelle demande de ramassage à traiter.',
        ];
    }
}