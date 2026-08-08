<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtapeTracabilite extends Model
{
    protected $table = 'etapes_tracabilite';

    protected $fillable = [
        'produit_id',
        'user_id',
        'type_etape',
        'localisation',
        'description',
        'date_etape',
        'statut',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
