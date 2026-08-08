<?php

namespace App\Http\Controllers;

use App\Models\CodeQr;
use App\Models\Produit;
use Illuminate\Http\Request;

class CodeQrController extends Controller
{
    // Scanner un QR code et afficher l'historique
    public function scan($code)
    {
        $codeQr = CodeQr::where('code_unique', $code)->firstOrFail();
        $produit = $codeQr->produit->load('etapes.user', 'signalements.user', 'user');
        return view('qr.historique', compact('produit', 'codeQr'));
    }

    // Afficher le QR code d'un produit
    public function show(Produit $produit)
    {
        $codeQr = $produit->codeQr;
        return view('qr.show', compact('produit', 'codeQr'));
    }
}
