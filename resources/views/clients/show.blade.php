
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Détails du client</h2>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Informations du client
        </div>

        <div class="card-body">

            <p><strong>Identifiant :</strong>
                {{ $client->id }}
            </p>

            <p><strong>Nom :</strong>
                {{ $client->nom }}
            </p>

            <p><strong>Prénom :</strong>
                {{ $client->prenom }}
            </p>

            <p><strong>Téléphone :</strong>
                {{ $client->telephone }}
            </p>

            <p><strong>Email :</strong>
                {{ $client->email ?? 'Non renseigné' }}
            </p>

            <p><strong>Adresse :</strong>
                {{ $client->adresse ?? 'Non renseignée' }}
            </p>

            <p><strong>Date d'enregistrement :</strong>
                {{ $client->created_at->format('d/m/Y H:i') }}
            </p>

        </div>
    </div>

    <div class="mt-3">

        <a href="{{ route('clients.edit', $client->id) }}"
           class="btn btn-warning">
            Modifier
        </a>

        <a href="{{ route('clients.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>

    </div>

</div>

@endsection
