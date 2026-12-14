
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des réparations</h2>

        <a href="{{ route('reparations.create') }}"
           class="btn btn-primary">
            + Nouvelle réparation
        </a>
    </div>

    {{-- Messages de confirmation --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Recherche --}}
    <div class="card mb-4">
        <div class="card-body">

            <form action="{{ route('reparations.index') }}" method="GET">

                <div class="input-group">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Rechercher une réparation..."
                           value="{{ $search }}">

                    <button type="submit" class="btn btn-dark">
                        Rechercher
                    </button>

                    <a href="{{ route('reparations.index') }}"
                       class="btn btn-secondary">
                        Réinitialiser
                    </a>

                </div>

            </form>

        </div>
    </div>


<form method="GET" action="{{ route('reparations.index') }}"
      class="row g-2 mb-4">

    <div class="col-md-5">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Rechercher une réparation..."
            value="{{ request('search') }}"
        >
    </div>

    <div class="col-md-4">
        <select name="statut" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="recu" @selected(request('statut') === 'recu')>
                En attente
            </option>
            <option value="en_cours" @selected(request('statut') === 'en_cours')>
                En cours
            </option>
            <option value="termine" @selected(request('statut') === 'termine')>
                Terminé
            </option>
            <option value="livre" @selected(request('statut') === 'livre')>
                Livré
            </option>
            <option value="annule" @selected(request('statut') === 'annule')>
                Annulé
            </option>
        </select>
    </div>

    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            Filtrer
        </button>

        <a href="{{ route('reparations.index') }}"
           class="btn btn-secondary">
            Réinitialiser
        </a>
    </div>

</form>

    {{-- Tableau des réparations --}}
    <div class="card">

        <div class="card-header">
            Liste des réparations
            <span class="badge bg-primary">
                {{ $reparations->total() }}
            </span>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Appareil</th>
                        <th>Panne</th>
                        <th>Date dépôt</th>
                        <th>Statut</th>
                        <th>Coût estimé</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($reparations as $reparation)


<td>
    <form method="POST"
          action="{{ route('reparations.updateStatut', $reparation->id) }}">

        @csrf
        @method('PATCH')

        <select name="statut"
                class="form-select form-select-sm"
                onchange="this.form.submit()">

            <option value="recu"
                @selected($reparation->statut === 'recu')>
                En attente
            </option>

            <option value="en_cours"
                @selected($reparation->statut === 'en_cours')>
                En cours
            </option>

            <option value="termine"
                @selected($reparation->statut === 'termine')>
                Terminé
            </option>

            <option value="livre"
                @selected($reparation->statut === 'livre')>
                Livré
            </option>

            <option value="annule"
                @selected($reparation->statut === 'annule')>
                Annulé
            </option>

        </select>
    </form>
</td>


                        <tr>
                            <td>{{ $reparation->id }}</td>

                            <td>
                                {{ $reparation->appareil->client->nom }}
                                {{ $reparation->appareil->client->prenom }}
                            </td>

                            <td>
                                {{ $reparation->appareil->type_appareil }}
                                {{ $reparation->appareil->marque }}
                                {{ $reparation->appareil->modele }}
                            </td>

                            <td>{{ $reparation->description_panne }}</td>

                            <td>
                                {{ $reparation->date_depot->format('d/m/Y') }}
                            </td>

                            <td>
                                @php
                                    $couleurs = [
                                        'recu' => 'secondary',
                                        'en_cours' => 'warning',
                                        'termine' => 'success',
                                        'livre' => 'primary',
                                        'annule' => 'danger',
                                    ];

                                    $statuts = [
                                        'recu' => 'Reçu',
                                        'en_cours' => 'En cours',
                                        'termine' => 'Terminé',
                                        'livre' => 'Livré',
                                        'annule' => 'Annulé',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $couleurs[$reparation->statut] ?? 'secondary' }}">
                                    {{ $statuts[$reparation->statut] ?? $reparation->statut }}
                                </span>
                            </td>

                            <td>
                                {{ number_format((float) $reparation->cout_estime, 0, ',', ' ') }}
                                Ar
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('reparations.show', $reparation->id) }}"
                                       class="btn btn-info btn-sm">
                                        Voir
                                    </a>

                                    <a href="{{ route('reparations.edit', $reparation->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Modifier
                                    </a>

                                    <form action="{{ route('reparations.destroy', $reparation->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette réparation ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Supprimer
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                Aucune réparation enregistrée pour le moment.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            {{ $reparations->links() }}

        </div>
    </div>

</div>

@endsection
