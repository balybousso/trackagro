<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'type',
        'quantite',
        'unite',
        'date_recolte',
        'lieu_production',
        'description',
        'user_id',
    ];

    // Un produit appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un produit a plusieurs étapes
    public function etapes()
    {
        return $this->hasMany(EtapeTracabilite::class);
    }

    // Un produit a un code QR
    public function codeQr()
    {
        return $this->hasOne(CodeQr::class);
    }

    // Un produit a plusieurs signalements
    public function signalements()
    {
        return $this->hasMany(Signalement::class);
    }
}
