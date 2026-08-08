<?php

namespace App\Http\Controllers;

use App\Models\EtapeTracabilite;
use App\Models\Produit;
use Illuminate\Http\Request;

class EtapeTracabiliteController extends Controller
{
    public function index()
    {
        $etapes = EtapeTracabilite::with('produit', 'user')->latest()->get();
        return view('etapes.index', compact('etapes'));
    }

    public function create()
    {
        $produits = Produit::all();
        return view('etapes.create', compact('produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'type_etape' => 'required|string',
            'localisation' => 'required|string',
            'description' => 'nullable|string',
            'date_etape' => 'required|date',
        ]);

        $ordre = ['Production', 'Transport', 'Stockage', 'Distribution', 'Vente'];

        $derniereEtape = \App\Models\EtapeTracabilite::where('produit_id', $request->produit_id)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($derniereEtape) {
            $indexDernier = array_search($derniereEtape->type_etape, $ordre);
            $indexNouveau = array_search($request->type_etape, $ordre);

            if ($indexNouveau <= $indexDernier) {
                return back()->withErrors([
                    'type_etape' => 'Erreur : vous devez suivre l\'ordre Production → Transport → Stockage → Distribution → Vente. La dernière étape enregistrée est : ' . $derniereEtape->type_etape
                ])->withInput();
            }
        } else {
            if ($request->type_etape !== 'Production') {
                return back()->withErrors([
                    'type_etape' => 'Erreur : la première étape doit être obligatoirement la Production.'
                ])->withInput();
            }
        }

        EtapeTracabilite::create([
            'produit_id' => $request->produit_id,
            'user_id' => auth()->id(),
            'type_etape' => $request->type_etape,
            'localisation' => $request->localisation,
            'description' => $request->description,
            'date_etape' => $request->date_etape,
            'statut' => $request->statut,

        ]);

        return redirect()->route('etapes.index')
            ->with('success', 'Étape enregistrée avec succès !');
    }

    public function show(EtapeTracabilite $etape)
    {
        return view('etapes.show', compact('etape'));
    }

    public function edit(EtapeTracabilite $etape)
    {
        $produits = Produit::all();
        return view('etapes.edit', compact('etape', 'produits'));
    }

    public function update(Request $request, EtapeTracabilite $etape)
    {
        $request->validate([
            'type_etape' => 'required|string',
            'localisation' => 'required|string',
            'description' => 'nullable|string',
            'date_etape' => 'required|date',
        ]);

        $etape->update($request->all());

        return redirect()->route('etapes.index')
            ->with('success', 'Étape mise à jour avec succès !');
    }

    public function destroy(EtapeTracabilite $etape)
    {
        $etape->delete();
        return redirect()->route('etapes.index')
            ->with('success', 'Étape supprimée avec succès !');
    }
}
