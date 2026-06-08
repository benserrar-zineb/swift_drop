<?php

namespace App\Notifications;

use App\Models\Retour;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ColisAuDepot extends Notification
{
    use Queueable;

    public function __construct(public Retour $retour) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $depot_nom       = Setting::get('depot_nom', 'Dépôt Principal');
        $depot_adresse   = Setting::get('depot_adresse', '');
        $depot_ville     = Setting::get('depot_ville', '');
        $depot_telephone = Setting::get('depot_telephone', '');

        return [
            'retour_id'      => $this->retour->id,
            'code_retour'    => $this->retour->code_retour,
            'commande'       => $this->retour->commande->numero_commande ?? '—',
            'depot_nom'      => $depot_nom,
            'depot_adresse'  => $depot_adresse . ', ' . $depot_ville,
            'depot_tel'      => $depot_telephone,
            'message'        => 'Votre colis (' . $this->retour->code_retour . ') est arrivé au dépôt. Venez le récupérer au : ' . $depot_adresse . ', ' . $depot_ville,
            'type'           => 'colis_au_depot',
        ];
    }
}