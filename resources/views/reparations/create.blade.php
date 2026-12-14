
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Enregistrer une nouvelle réparation</h2>

        <a href="{{ route('reparations.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>
    </div>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            Informations de la réparation
        </div>

        <div class="card-body">

            <form action="{{ route('reparations.store') }}" method="POST">

                @csrf

                {{-- Sélection de l'appareil --}}
                <div class="mb-3">
                    <label for="appareil_id" class="form-label">
                        Appareil et propriétaire *
                    </label>

                    <select name="appareil_id"
                            id="appareil_id"
                            class="form-select"
                            required>

                        <option value="">-- Sélectionner un appareil --</option>

                        @forelse ($appareils as $appareil)

                            <option value="{{ $appareil->id }}"
                                {{ old('appareil_id') == $appareil->id ? 'selected' : '' }}>

                                {{ $appareil->type_appareil }}
                                - {{ $appareil->marque }}
                                {{ $appareil->modele }}
                                | Client :
                                {{ $appareil->client->nom }}
                                {{ $appareil->client->prenom }}

                            </option>

                        @empty

                            <option value="" disabled>
                                Aucun appareil enregistré
                            </option>

                        @endforelse

                    </select>

                    @if ($appareils->isEmpty())
                        <small class="text-danger">
                            Vous devez d'abord enregistrer un appareil.
                        </small>
                    @endif
                </div>

                <hr>

                {{-- Description de la panne --}}
                <div class="mb-3">
                    <label for="description_panne" class="form-label">
                        Description de la panne *
                    </label>

                    <textarea name="description_panne"
                              id="description_panne"
                              class="form-control"
                              rows="4"
                              required
                              placeholder="Décrire le problème signalé par le client...">{{ old('description_panne') }}</textarea>
                </div>

                {{-- Diagnostic --}}
                <div class="mb-3">
                    <label for="diagnostic" class="form-label">
                        Diagnostic technique
                    </label>

                    <textarea name="diagnostic"
                              id="diagnostic"
                              class="form-control"
                              rows="3"
                              placeholder="Résultat du diagnostic...">{{ old('diagnostic') }}</textarea>
                </div>

                {{-- Travail effectué --}}
                <div class="mb-3">
                    <label for="travail_effectue" class="form-label">
                        Travail effectué
                    </label>

                    <textarea name="travail_effectue"
                              id="travail_effectue"
                              class="form-control"
                              rows="3"
                              placeholder="Décrire les interventions réalisées...">{{ old('travail_effectue') }}</textarea>
                </div>

                <hr>

                {{-- Statut --}}
                <div class="mb-3">
                    <label for="statut" class="form-label">
                        Statut de la réparation *
                    </label>

                    <select name="statut"
                            id="statut"
                            class="form-select"
                            required>

                        <option value="recu"
                            {{ old('statut', 'recu') == 'recu' ? 'selected' : '' }}>
                            Reçu
                        </option>

                        <option value="en_cours"
                            {{ old('statut') == 'en_cours' ? 'selected' : '' }}>
                            En cours
                        </option>

                        <option value="termine"
                            {{ old('statut') == 'termine' ? 'selected' : '' }}>
                            Terminé
                        </option>

                        <option value="livre"
                            {{ old('statut') == 'livre' ? 'selected' : '' }}>
                            Livré
                        </option>

                        <option value="annule"
                            {{ old('statut') == 'annule' ? 'selected' : '' }}>
                            Annulé
                        </option>

                    </select>
                </div>

                {{-- Date de dépôt --}}
                <div class="mb-3">
                    <label for="date_depot" class="form-label">
                        Date de dépôt *
                    </label>

                    <input type="date"
                           name="date_depot"
                           id="date_depot"
                           class="form-control"
                           value="{{ old('date_depot', date('Y-m-d')) }}"
                           required>
                </div>

                {{-- Date prévue --}}
                <div class="mb-3">
                    <label for="date_fin_prevue" class="form-label">
                        Date de fin prévue
                    </label>

                    <input type="date"
                           name="date_fin_prevue"
                           id="date_fin_prevue"
                           class="form-control"
                           value="{{ old('date_fin_prevue') }}">
                </div>

                {{-- Date réelle --}}
                <div class="mb-3">
                    <label for="date_fin_reelle" class="form-label">
                        Date de fin réelle
                    </label>

                    <input type="date"
                           name="date_fin_reelle"
                           id="date_fin_reelle"
                           class="form-control"
                           value="{{ old('date_fin_reelle') }}">
                </div>

                <hr>

                {{-- Coût estimé --}}
                <div class="mb-3">
                    <label for="cout_estime" class="form-label">
                        Coût estimé (Ariary) *
                    </label>

                    <input type="number"
                           name="cout_estime"
                           id="cout_estime"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="{{ old('cout_estime', 0) }}"
                           required>
                </div>

                {{-- Coût final --}}
                <div class="mb-3">
                    <label for="cout_final" class="form-label">
                        Coût final (Ariary)
                    </label>

                    <input type="number"
                           name="cout_final"
                           id="cout_final"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="{{ old('cout_final') }}">
                </div>

                <div class="mt-4">

                    <button type="submit" class="btn btn-success">
                        Enregistrer la réparation
                    </button>

                    <a href="{{ route('reparations.index') }}"
                       class="btn btn-secondary">
                        Annuler
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
