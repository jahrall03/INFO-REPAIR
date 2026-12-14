
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2 class="fw-bold mb-4">Modifier un paiement</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('paiements.update', $paiement->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Réparation concernée</label>

                    <select name="reparation_id" class="form-select" required>
                        @foreach($reparations as $reparation)
                            <option value="{{ $reparation->id }}"
                                {{ old('reparation_id', $paiement->reparation_id) == $reparation->id ? 'selected' : '' }}>

                                Réparation #{{ $reparation->id }} -
                                {{ $reparation->appareil->client->nom ?? 'Client inconnu' }}
                                {{ $reparation->appareil->client->prenom ?? '' }} -
                                {{ $reparation->appareil->marque ?? '' }}
                                {{ $reparation->appareil->modele ?? '' }}

                            </option>
                        @endforeach
                    </select>

                    @error('reparation_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Montant payé (Ar)</label>

                    <input type="number"
                           name="montant"
                           step="0.01"
                           min="0.01"
                           value="{{ old('montant', $paiement->montant) }}"
                           class="form-control"
                           required>

                    @error('montant')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mode de paiement</label>

                    <select name="mode_paiement" class="form-select" required>
                        @foreach(['Espèces', 'Mobile Money', 'Virement bancaire', 'Carte bancaire', 'Autre'] as $mode)
                            <option value="{{ $mode }}"
                                {{ old('mode_paiement', $paiement->mode_paiement) == $mode ? 'selected' : '' }}>
                                {{ $mode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Référence</label>

                    <input type="text"
                           name="reference"
                           value="{{ old('reference', $paiement->reference) }}"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Date du paiement</label>

                    <input type="date"
                           name="date_paiement"
                           value="{{ old('date_paiement', $paiement->date_paiement?->format('Y-m-d')) }}"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observation</label>

                    <textarea name="observation"
                              class="form-control"
                              rows="3">{{ old('observation', $paiement->observation) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                    Annuler
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
