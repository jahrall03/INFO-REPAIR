<?php

namespace App\Http\Controllers;

use App\Models\Appareil;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppareilController extends Controller
{
    // Liste, recherche et pagination
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Appareil::with('client');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('type_appareil', 'like', "%{$search}%")
                  ->orWhere('marque', 'like', "%{$search}%")
                  ->orWhere('modele', 'like', "%{$search}%")
                  ->orWhere('numero_serie', 'like', "%{$search}%");
            });
        }

        $appareils = $query->latest()
                           ->paginate(10)
                           ->withQueryString();

        return view('appareils.index', compact('appareils', 'search'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $clients = Client::orderBy('nom')->orderBy('prenom')->get();

        return view('appareils.create', compact('clients'));
    }

    // Enregistrement
    
public function store(Request $request)
{
    $validated = $request->validate([
        'client_id' => 'required|exists:clients,id',
        'type_appareil' => 'required|string|max:100',
        'marque' => 'required|string|max:100',
        'modele' => 'nullable|string|max:100',
        'numero_serie' => 'nullable|string|max:150|unique:appareils,numero_serie',
        'description' => 'nullable|string|max:1000',
    ]);

    Appareil::create($validated);

    return redirect()
        ->route('appareils.index')
        ->with('success', 'Appareil enregistré avec succès.');
}


    // Détails
    
public function show(Appareil $appareil)
{
    $appareil->load('client');

    return view('appareils.show', compact('appareil'));
}

public function edit(Appareil $appareil)
{
    $clients = Client::orderBy('nom')
        ->orderBy('prenom')
        ->get();

    return view('appareils.edit', compact('appareil', 'clients'));
}


    // Mise à jour
    public function update(Request $request, Appareil $appareil)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type_appareil' => 'required|string|max:100',
            'marque' => 'required|string|max:100',
            'modele' => 'nullable|string|max:100',
            'numero_serie' => [
                'nullable',
                'string',
                'max:150',
                Rule::unique('appareils', 'numero_serie')->ignore($appareil->id),
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $appareil->update($validated);

        return redirect()
            ->route('appareils.index')
            ->with('success', 'Appareil modifié avec succès.');
    }

    // Suppression
    public function destroy(Appareil $appareil)
    {
        if ($appareil->reparations()->exists()) {
            return redirect()
                ->route('appareils.index')
                ->with('error', 'Impossible de supprimer cet appareil : il possède un historique de réparations.');
        }

        $appareil->delete();

        return redirect()
            ->route('appareils.index')
            ->with('success', 'Appareil supprimé avec succès.');
    }
}
