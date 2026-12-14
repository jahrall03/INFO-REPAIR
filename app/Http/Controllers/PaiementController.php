<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Reparation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaiementController extends Controller
{
    /**
     * Afficher la liste des paiements.
     */
    public function index(): View
    {
        $paiements = Paiement::with([
            'reparation.appareil.client'
        ])
        ->latest('date_paiement')
        ->paginate(10);

        return view('paiements.index', compact('paiements'));
    }

    /**
     * Afficher le formulaire d'ajout.
     */
    public function create(): View
    {
        $reparations = Reparation::with('appareil.client')
            ->latest()
            ->get();

        return view('paiements.create', compact('reparations'));
    }

    /**
     * Enregistrer un nouveau paiement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reparation_id' => 'required|exists:reparations,id',
            'montant' => 'required|numeric|min:0.01',
            'mode_paiement' => 'required|string|max:50',
            'reference' => 'nullable|string|max:255',
            'date_paiement' => 'required|date',
            'observation' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {

            $reparation = Reparation::whereKey($validated['reparation_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Le coût final est prioritaire.
            // Si aucun coût final n'est défini, on utilise le coût estimé.
            $montantTotal = (float) (
                $reparation->cout_final ?? $reparation->cout_estime ?? 0
            );

            $montantDejaPaye = (float) $reparation->paiements()
                ->sum('montant');

            $soldeRestant = $montantTotal - $montantDejaPaye;

            if ((float) $validated['montant'] > $soldeRestant) {
                throw ValidationException::withMessages([
                    'montant' => 'Le montant dépasse le solde restant à payer : '
                        . number_format(max(0, $soldeRestant), 2, ',', ' ')
                        . ' Ar.',
                ]);
            }

            $reparation->paiements()->create([
                'montant' => $validated['montant'],
                'mode_paiement' => $validated['mode_paiement'],
                'reference' => $validated['reference'] ?? null,
                'date_paiement' => $validated['date_paiement'],
                'observation' => $validated['observation'] ?? null,
            ]);
        });

        return redirect()
            ->route('paiements.index')
            ->with('success', 'Le paiement a été enregistré avec succès.');
    }

    /**
     * Afficher les détails d'un paiement.
     */
    public function show(string $id): View
    {
        $paiement = Paiement::with([
            'reparation.appareil.client'
        ])->findOrFail($id);

        return view('paiements.show', compact('paiement'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(string $id): View
    {
        $paiement = Paiement::with('reparation')
            ->findOrFail($id);

        $reparations = Reparation::with('appareil.client')
            ->latest()
            ->get();

        return view('paiements.edit', compact(
            'paiement',
            'reparations'
        ));
    }

    /**
     * Modifier un paiement.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'reparation_id' => 'required|exists:reparations,id',
            'montant' => 'required|numeric|min:0.01',
            'mode_paiement' => 'required|string|max:50',
            'reference' => 'nullable|string|max:255',
            'date_paiement' => 'required|date',
            'observation' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $id) {

            $paiement = Paiement::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $reparation = Reparation::whereKey($validated['reparation_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $montantTotal = (float) (
                $reparation->cout_final ?? $reparation->cout_estime ?? 0
            );

            // Exclure le paiement en cours de modification du calcul.
            $montantDejaPaye = (float) $reparation->paiements()
                ->where('id', '!=', $paiement->id)
                ->sum('montant');

            $soldeRestant = $montantTotal - $montantDejaPaye;

            if ((float) $validated['montant'] > $soldeRestant) {
                throw ValidationException::withMessages([
                    'montant' => 'Le montant dépasse le solde restant à payer : '
                        . number_format(max(0, $soldeRestant), 2, ',', ' ')
                        . ' Ar.',
                ]);
            }

            $paiement->update([
                'reparation_id' => $validated['reparation_id'],
                'montant' => $validated['montant'],
                'mode_paiement' => $validated['mode_paiement'],
                'reference' => $validated['reference'] ?? null,
                'date_paiement' => $validated['date_paiement'],
                'observation' => $validated['observation'] ?? null,
            ]);
        });

        return redirect()
            ->route('paiements.index')
            ->with('success', 'Le paiement a été modifié avec succès.');
    }

    /**
     * Supprimer un paiement.
     */
    public function destroy(string $id): RedirectResponse
    {
        $paiement = Paiement::findOrFail($id);

        $paiement->delete();

        return redirect()
            ->route('paiements.index')
            ->with('success', 'Le paiement a été supprimé avec succès.');
    }
}