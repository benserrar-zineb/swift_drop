<?php
 
namespace App\Models;
 
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 
class User extends Authenticatable
{
    use Notifiable;
 
    protected $fillable = [
        'nom', 'name', 'email', 'password',
        'telephone', 'adresse', 'role',
        'ville', 'nom_banque', 'numero_compte'
    ];
 
    protected $hidden = [
        'password', 'remember_token',
    ];
 
    
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'commercant_id');
    }
 
    
    public function livraisons()
    {
        return $this->hasMany(Commande::class, 'livreur_id');
    }
}