
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Détails de la réparation</h2>

        <a href="{{ route('reparations.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            Réparation N° {{ $reparation->id }}
        </div>

        <div class="card-body">

            <h5 class="text-primary mb-3">Informations du client</h5>

            <p>
                <strong>Nom :</strong>
                {{ $reparation->appareil->client->nom }}
                {{ $reparation->appareil->client->prenom }}
            </p>

            <p>
                <strong>Téléphone :</strong>
                {{ $reparation->appareil->client->telephone }}
            </p>

            <p>
                <strong>Email :</strong>
                {{ $reparation->appareil->client->email ?? 'Non renseigné' }}
            </p>

            <hr>

            <h5 class="text-primary mb-3">Informations de l'appareil</h5>

            <p>
                <strong>Type :</strong>
                {{ $reparation->appareil->type_appareil }}
            </p>

            <p>
                <strong>Marque :</strong>
                {{ $reparation->appareil->marque }}
            </p>

            <p>
                <strong>Modèle :</strong>
                {{ $reparation->appareil->modele ?? 'Non renseigné' }}
            </p>

            <p>
                <strong>Numéro de série :</strong>
                {{ $reparation->appareil->numero_serie ?? 'Non renseigné' }}
            </p>

            <hr>

            <h5 class="text-primary mb-3">Suivi technique</h5>

            <p>
                <strong>Description de la panne :</strong><br>
                {{ $reparation->description_panne }}
            </p>

            <p>
                <strong>Diagnostic :</strong><br>
                {{ $reparation->diagnostic ?? 'Non renseigné' }}
            </p>

            <p>
                <strong>Travail effectué :</strong><br>
                {{ $reparation->travail_effectue ?? 'Non renseigné' }}
            </p>

            <p>
                <strong>Statut :</strong>
                {{ [
                    'recu' => 'Reçu',
                    'en_cours' => 'En cours',
                    'termine' => 'Terminé',
                    'livre' => 'Livré',
                    'annule' => 'Annulé'
                ][$reparation->statut] ?? $reparation->statut }}
            </p>

            <hr>

            <h5 class="text-primary mb-3">Dates et coûts</h5>

            <p>
                <strong>Date de dépôt :</strong>
                {{ $reparation->date_depot?->format('d/m/Y') ?? 'Non renseignée' }}
            </p>

            <p>
                <strong>Fin prévue :</strong>
                {{ $reparation->date_fin_prevue?->format('d/m/Y') ?? 'Non renseignée' }}
            </p>

            <p>
                <strong>Fin réelle :</strong>
                {{ $reparation->date_fin_reelle?->format('d/m/Y') ?? 'Non renseignée' }}
            </p>

            <p>
                <strong>Coût estimé :</strong>
                {{ number_format((float) $reparation->cout_estime, 0, ',', ' ') }} Ar
            </p>

            <p>
                <strong>Coût final :</strong>
                {{ $reparation->cout_final !== null
                    ? number_format((float) $reparation->cout_final, 0, ',', ' ') . ' Ar'
                    : 'Non renseigné' }}
            </p>

        </div>
    </div>

    <div class="mt-3">

        <a href="{{ route('reparations.edit', $reparation->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('reparations.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>

    </div>

</div>

@endsection
