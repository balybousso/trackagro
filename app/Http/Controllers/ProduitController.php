<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\CodeQr;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProduitController extends Controller
{
    // Liste tous les produits
    public function index()
    {
        $produits = Produit::with('user', 'codeQr')->latest()->get();
        return view('produits.index', compact('produits'));
    }

    // Formulaire création
    public function create()
    {
        return view('produits.create');
    }

    // Enregistrer un produit
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'quantite' => 'required|numeric',
            'unite' => 'required|string',
            'date_recolte' => 'required|date',
            'lieu_production' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $produit = Produit::create([
            'nom' => $request->nom,
            'type' => $request->type,
            'quantite' => $request->quantite,
            'unite' => $request->unite,
            'date_recolte' => $request->date_recolte,
            'lieu_production' => $request->lieu_production,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        // Générer le code QR automatiquement
        CodeQr::create([
            'produit_id' => $produit->id,
            'code_unique' => Str::uuid(),
            'date_generation' => now(),
            'statut' => 'actif',
        ]);

        return redirect()->route('produits.index')
            ->with('success', 'Produit enregistré et code QR généré avec succès !');
    }

    // Afficher un produit
    public function show(Produit $produit)
    {
        $produit->load('user', 'codeQr', 'etapes.user', 'signalements.user');
        return view('produits.show', compact('produit'));
    }

    // Formulaire modification
    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    // Mettre à jour
    public function update(Request $request, Produit $produit)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'quantite' => 'required|numeric',
            'unite' => 'required|string',
            'date_recolte' => 'required|date',
            'lieu_production' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $produit->update($request->all());

        return redirect()->route('produits.index')
            ->with('success', 'Produit mis à jour avec succès !');
    }

    // Supprimer
    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé avec succès !');
    }
}
