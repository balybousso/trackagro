<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    protected $fillable = [
        'produit_id', 'user_id', 'type_probleme', 'description',
        'statut', 'date_signalement', 'prix_paye', 'lieu_incident',
        'point_de_vente', 'etape_concernee',
    ];

    public function produit() { return $this->belongsTo(Produit::class); }
    public function user() { return $this->belongsTo(User::class); }
}
