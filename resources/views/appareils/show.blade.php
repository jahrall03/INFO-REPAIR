
@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Détails de l'appareil</h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Informations de l'appareil
        </div>

        <div class="card-body">

            <p><strong>Client :</strong>
                {{ $appareil->client->nom }}
                {{ $appareil->client->prenom }}
            </p>

            <p><strong>Téléphone :</strong>
                {{ $appareil->client->telephone }}
            </p>

            <p><strong>Type :</strong>
                {{ $appareil->type_appareil }}
            </p>

            <p><strong>Marque :</strong>
                {{ $appareil->marque }}
            </p>

            <p><strong>Modèle :</strong>
                {{ $appareil->modele ?? 'Non renseigné' }}
            </p>

            <p><strong>Numéro de série :</strong>
                {{ $appareil->numero_serie ?? 'Non renseigné' }}
            </p>

            <p><strong>Description :</strong>
                {{ $appareil->description ?? 'Aucune description' }}
            </p>

            <p><strong>Date d'enregistrement :</strong>
                {{ $appareil->created_at->format('d/m/Y H:i') }}
            </p>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('appareils.edit', $appareil->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('appareils.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>
    </div>
</div>

@endsection
