
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="mb-4">
        <h2 class="fw-bold">Enregistrer un paiement</h2>
        <p class="text-muted">Associer un paiement à une réparation.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('paiements.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Réparation concernée</label>

                    <select name="reparation_id"
                            class="form-select @error('reparation_id') is-invalid @enderror"
                            required>

                        <option value="">-- Sélectionner une réparation --</option>

                        @foreach($reparations as $reparation)
                            <option value="{{ $reparation->id }}"
                                {{ old('reparation_id') == $reparation->id ? 'selected' : '' }}>

                                Réparation #{{ $reparation->id }} -
                                {{ $reparation->appareil->client->nom ?? 'Client inconnu' }}
                                {{ $reparation->appareil->client->prenom ?? '' }} -
                                {{ $reparation->appareil->marque ?? '' }}
                                {{ $reparation->appareil->modele ?? '' }}

                            </option>
                        @endforeach

                    </select>

                    @error('reparation_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Montant payé (Ar)</label>

                    <input type="number"
                           name="montant"
                           step="0.01"
                           min="0.01"
                           value="{{ old('montant') }}"
                           class="form-control @error('montant') is-invalid @enderror"
                           required>

                    @error('montant')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mode de paiement</label>

                    <select name="mode_paiement" class="form-select" required>
                        <option value="">-- Choisir un mode --</option>
                        <option value="Espèces" {{ old('mode_paiement') == 'Espèces' ? 'selected' : '' }}>Espèces</option>
                        <option value="Mobile Money" {{ old('mode_paiement') == 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                        <option value="Virement bancaire" {{ old('mode_paiement') == 'Virement bancaire' ? 'selected' : '' }}>Virement bancaire</option>
                        <option value="Carte bancaire" {{ old('mode_paiement') == 'Carte bancaire' ? 'selected' : '' }}>Carte bancaire</option>
                        <option value="Autre" {{ old('mode_paiement') == 'Autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Référence du paiement</label>

                    <input type="text"
                           name="reference"
                           value="{{ old('reference') }}"
                           class="form-control"
                           placeholder="Facultatif">
                </div>

                <div class="mb-3">
                    <label class="form-label">Date du paiement</label>

                    <input type="date"
                           name="date_paiement"
                           value="{{ old('date_paiement', date('Y-m-d')) }}"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Observation</label>

                    <textarea name="observation"
                              class="form-control"
                              rows="3"
                              placeholder="Observation facultative">{{ old('observation') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Enregistrer
                    </button>

                    <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                        Annuler
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
