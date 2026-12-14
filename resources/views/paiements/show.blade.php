
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Détails du paiement</h2>

        <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
            Retour
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Paiement N° {{ $paiement->id }}
        </div>

        <div class="card-body">

            <h5 class="text-primary mb-3">Informations du client</h5>

            <p>
                <strong>Nom :</strong>
                {{ $paiement->reparation->appareil->client->nom ?? 'N/A' }}
                {{ $paiement->reparation->appareil->client->prenom ?? '' }}
            </p>

            <p>
                <strong>Téléphone :</strong>
                {{ $paiement->reparation->appareil->client->telephone ?? 'N/A' }}
            </p>

            <hr>

            <h5 class="text-primary mb-3">Informations de la réparation</h5>

            <p>
                <strong>Appareil :</strong>
                {{ $paiement->reparation->appareil->marque ?? 'N/A' }}
                {{ $paiement->reparation->appareil->modele ?? '' }}
            </p>

            <p>
                <strong>Description de la panne :</strong>
                {{ $paiement->reparation->description_panne ?? 'N/A' }}
            </p>

            <hr>

            <h5 class="text-primary mb-3">Informations du paiement</h5>

            <p>
                <strong>Montant payé :</strong>
                <span class="text-success fw-bold">
                    {{ number_format((float) $paiement->montant, 2, ',', ' ') }} Ar
                </span>
            </p>

            <p>
                <strong>Mode de paiement :</strong>
                {{ $paiement->mode_paiement }}
            </p>

            <p>
                <strong>Référence :</strong>
                {{ $paiement->reference ?? 'Non renseignée' }}
            </p>

            <p>
                <strong>Date :</strong>
                {{ $paiement->date_paiement?->format('d/m/Y') }}
            </p>

            <p>
                <strong>Observation :</strong>
                {{ $paiement->observation ?? 'Aucune observation' }}
            </p>

            <a href="{{ route('paiements.edit', $paiement->id) }}"
               class="btn btn-warning mt-3">
                <i class="bi bi-pencil"></i> Modifier
            </a>

        </div>
    </div>

</div>

@endsection
