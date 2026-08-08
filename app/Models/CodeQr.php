<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeQr extends Model
{
    protected $table = 'codes_qr';

    protected $fillable = [
        'produit_id',
        'code_unique',
        'image_path',
        'date_generation',
        'statut',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
