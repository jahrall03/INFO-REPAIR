
@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Tableau de bord</h2>
        <p class="text-muted">
            Bienvenue dans votre espace de gestion INFO-REPAIR.
            
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-warning">Réparations en attente</h6>
                <h2 class="fw-bold">
                    {{ $enAttente }}
                </h2>
                <a href="{{ route('reparations.index', ['statut' => 'recu']) }}"
                   class="btn btn-outline-warning btn-sm">
                    Voir les réparations
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-primary">Réparations en cours</h6>
                <h2 class="fw-bold">
                    {{ $enCours }}
                </h2>
                <a href="{{ route('reparations.index', ['statut' => 'en_cours']) }}"
                   class="btn btn-outline-primary btn-sm">
                    Voir les réparations
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-success">Réparations terminées</h6>
                <h2 class="fw-bold">
                    {{ $terminees }}
                </h2>
                <a href="{{ route('reparations.index', ['statut' => 'termine']) }}"
                   class="btn btn-outline-success btn-sm">
                    Voir les réparations
                </a>
            </div>
        </div>
    </div>

</div>

        </p>
        
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h4>Bienvenue, {{ Auth::user()->name }} !</h4>
            <p class="text-muted mb-0">
                Sélectionnez un module pour commencer votre travail.
            </p>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Gestion de l'activité</h5>

    <div class="row g-4">

        <!-- Module Clients -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-people fs-1 text-primary"></i>
                    </div>

                    <h5 class="fw-bold">Gestion des clients</h5>

                    <p class="text-muted">
                        Ajouter, consulter, modifier et supprimer
                        les informations des clients.
                    </p>

                    <a href="{{ route('clients.index') }}"
                       class="btn btn-primary w-100">
                        Accéder aux clients
                    </a>
                </div>
            </div>
        </div>

        <!-- Module Appareils -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-pc-display fs-1 text-success"></i>
                    </div>

                    <h5 class="fw-bold">Gestion des appareils</h5>

                    <p class="text-muted">
                        Enregistrer les équipements et les associer
                        à leurs propriétaires.
                    </p>

                    <a href="{{ route('appareils.index') }}"
                       class="btn btn-success w-100">
                        Accéder aux appareils
                    </a>
                </div>
            </div>
        </div>

        <!-- Module Réparations -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-tools fs-1 text-warning"></i>
                    </div>

                    <h5 class="fw-bold">Gestion des réparations</h5>

                    <p class="text-muted">
                        Enregistrer les pannes, suivre les interventions
                        et gérer les statuts.
                    </p>

                    <a href="{{ route('reparations.index') }}"
                       class="btn btn-warning w-100">
                        Accéder aux réparations
                    </a>
                </div>
            </div>
        </div>

        <!-- Module Paiements à venir -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-wallet2 fs-1 text-secondary"></i>
                    </div>

                    <h5 class="fw-bold">Gestion des paiements</h5>

                    <p class="text-muted">
                        Enregistrement et suivi des paiements
                        des réparations.
                    </p>

                    <button class="btn btn-secondary w-100" disabled>
                        Prochainement
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
