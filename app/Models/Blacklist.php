<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    protected $fillable = [
        'commercant_id',
        'telephone',
        'nom',
        'raison',
    ];

    public function commercant()
    {
        return $this->belongsTo(User::class, 'commercant_id');
    }
}