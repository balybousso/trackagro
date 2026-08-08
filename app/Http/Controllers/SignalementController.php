<?php

namespace App\Http\Controllers;

use App\Models\Signalement;
use App\Models\Produit;
use Illuminate\Http\Request;

class SignalementController extends Controller
{
    public function index()
    {
        $signalements = Signalement::with('produit', 'user')->latest()->get();
        return view('signalements.index', compact('signalements'));
    }

    public function create()
    {
        $produits = Produit::all();
        return view('signalements.create', compact('produits'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'type_probleme' => 'required|string',
            'description' => 'required|string',
            'prix_paye' => 'nullable|numeric',
            'lieu_incident' => 'nullable|string',
            'point_de_vente' => 'nullable|string',
            'etape_concernee' => 'nullable|string',
        ]);

        Signalement::create([
            'produit_id' => $request->produit_id,
            'user_id' => auth()->id(),
            'type_probleme' => $request->type_probleme,
            'description' => $request->description,
            'statut' => 'En cours',
            'date_signalement' => now(),
            'prix_paye' => $request->prix_paye,
            'lieu_incident' => $request->lieu_incident,
            'point_de_vente' => $request->point_de_vente,
            'etape_concernee' => $request->etape_concernee,
        ]);

        return redirect()->route('signalements.index')
            ->with('success', 'Signalement enregistré avec succès !');
    }
    public function show(Signalement $signalement)
    {
        return view('signalements.show', compact('signalement'));
    }

    public function edit(Signalement $signalement)
    {
        return view('signalements.edit', compact('signalement'));
    }

    public function update(Request $request, Signalement $signalement)
    {
        $request->validate([
            'type_probleme' => 'required|string',
            'description' => 'required|string',
            'statut' => 'required|string',
        ]);

        $signalement->update($request->all());

        return redirect()->route('signalements.index')
            ->with('success', 'Signalement mis à jour avec succès !');
    }

    public function destroy(Signalement $signalement)
    {
        $signalement->delete();
        return redirect()->route('signalements.index')
            ->with('success', 'Signalement supprimé avec succès !');
    }
}
