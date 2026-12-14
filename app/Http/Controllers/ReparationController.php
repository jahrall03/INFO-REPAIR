<?php
namespace App\Http\Controllers;

use App\Models\Appareil;
use App\Models\Reparation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ReparationController extends Controller
{
    // 1. Liste et recherche des réparations
    public function index(Request $request): View
    {
    $statut = $request->input('statut');
    $search = $request->input('search');
    $search = $request->input('search');


        $query = Reparation::with('appareil.client');

if (in_array($statut, ['recu', 'en_cours', 'termine', 'livre', 'annule'])) {
    $query->where('statut', $statut);
}
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description_panne', 'like', "%{$search}%")
                  ->orWhere('diagnostic', 'like', "%{$search}%")
                  ->orWhere('statut', 'like', "%{$search}%")
                  ->orWhereHas('appareil', function ($a) use ($search) {
                      $a->where('marque', 'like', "%{$search}%")
                        ->orWhere('modele', 'like', "%{$search}%");
                  })
                  ->orWhereHas('appareil.client', function ($c) use ($search) {
                      $c->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%");
                  });
            });
        }

        $reparations = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reparations.index', compact(
            'reparations',
            'search'
        ));

        return view('reparations.index', compact(
    'reparations',
    'search',
    'statut'
));
    }

    // 2. Formulaire d'ajout
    public function create(): View
    {
        $appareils = Appareil::with('client')
            ->latest()
            ->get();

        return view('reparations.create', compact('appareils'));
    }

    // 3. Enregistrement d'une réparation
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'appareil_id' => 'required|exists:appareils,id',
            'description_panne' => 'required|string|max:2000',
            'diagnostic' => 'nullable|string|max:2000',
            'travail_effectue' => 'nullable|string|max:2000',
            'statut' => [
                'required',
                Rule::in(['recu', 'en_cours', 'termine', 'livre', 'annule']),
            ],
            'date_depot' => 'required|date',
            'date_fin_prevue' => 'nullable|date|after_or_equal:date_depot',
            'date_fin_reelle' => 'nullable|date',
            'cout_estime' => 'required|numeric|min:0',
            'cout_final' => 'nullable|numeric|min:0',
        ]);

        Reparation::create($validated);

        return redirect()
            ->route('reparations.index')
            ->with('success', 'Réparation enregistrée avec succès.');
    }

    // 4. Affichage des détails d'une réparation
    public function show(Reparation $reparation): View
    {
        $reparation->load('appareil.client', 'paiements');

        return view('reparations.show', compact('reparation'));
    }

    // 5. Formulaire de modification
    public function edit(Reparation $reparation): View
    {
        $appareils = Appareil::with('client')
            ->latest()
            ->get();

        return view('reparations.edit', compact(
            'reparation',
            'appareils'
        ));
    }

    // 6. Enregistrement des modifications
    public function update(
        Request $request,
        Reparation $reparation
    ): RedirectResponse {
        $validated = $request->validate([
            'appareil_id' => 'required|exists:appareils,id',
            'description_panne' => 'required|string|max:2000',
            'diagnostic' => 'nullable|string|max:2000',
            'travail_effectue' => 'nullable|string|max:2000',
            'statut' => [
                'required',
                Rule::in(['recu', 'en_cours', 'termine', 'livre', 'annule']),
            ],
            'date_depot' => 'required|date',
            'date_fin_prevue' => 'nullable|date|after_or_equal:date_depot',
            'date_fin_reelle' => 'nullable|date',
            'cout_estime' => 'required|numeric|min:0',
            'cout_final' => 'nullable|numeric|min:0',
        ]);

        $reparation->update($validated);

        return redirect()
            ->route('reparations.index')
            ->with('success', 'Réparation modifiée avec succès.');
    }
// Changer rapidement le statut d'une réparation
public function updateStatut(
    Request $request,
    Reparation $reparation
): RedirectResponse {

    $validated = $request->validate([
        'statut' => [
            'required',
            Rule::in([
                'recu',
                'en_cours',
                'termine',
                'livre',
                'annule'
            ]),
        ],
    ]);

    $reparation->statut = $validated['statut'];

    // Enregistrer automatiquement la date de fin
    if ($validated['statut'] === 'termine'
        && !$reparation->date_fin_reelle) {
        $reparation->date_fin_reelle = now()->toDateString();
    }

    $reparation->save();

    return redirect()
        ->back()
        ->with('success', 'Statut de la réparation mis à jour.');
}
    // 7. Suppression d'une réparation
    public function destroy(Reparation $reparation): RedirectResponse
    {
        if ($reparation->paiements()->exists()) {
            return redirect()
                ->route('reparations.index')
                ->with(
                    'error',
                    'Impossible de supprimer cette réparation : elle possède déjà des paiements.'
                );
        }

    
        $reparation->delete();

        return redirect()
            ->route('reparations.index')
            ->with('success', 'Réparation supprimée avec succès.');
    }
}
