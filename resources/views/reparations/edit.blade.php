
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Modifier une réparation</h2>

        <a href="{{ route('reparations.index') }}"
           class="btn btn-secondary">
            Retour à la liste
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs :</strong>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">

        <div class="card-header bg-warning">
            Modification de la réparation N° {{ $reparation->id }}
        </div>

        <div class="card-body">

            <form action="{{ route('reparations.update', $reparation->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Appareil --}}
                <div class="mb-3">
                    <label class="form-label">Appareil et propriétaire *</label>

                    <select name="appareil_id" class="form-select" required>

                        <option value="">Sélectionner un appareil</option>

                        @foreach ($appareils as $appareil)

                            <option value="{{ $appareil->id }}"
                                {{ old('appareil_id', $reparation->appareil_id) == $appareil->id ? 'selected' : '' }}>

                                {{ $appareil->type_appareil }}
                                - {{ $appareil->marque }}
                                {{ $appareil->modele }}
                                | Client :
                                {{ $appareil->client->nom }}
                                {{ $appareil->client->prenom }}

                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- Panne --}}
                <div class="mb-3">
                    <label class="form-label">Description de la panne *</label>

                    <textarea name="description_panne"
                              class="form-control"
                              rows="3"
                              required>{{ old('description_panne', $reparation->description_panne) }}</textarea>
                </div>

                {{-- Diagnostic --}}
                <div class="mb-3">
                    <label class="form-label">Diagnostic</label>

                    <textarea name="diagnostic"
                              class="form-control"
                              rows="3">{{ old('diagnostic', $reparation->diagnostic) }}</textarea>
                </div>

                {{-- Travail --}}
                <div class="mb-3">
                    <label class="form-label">Travail effectué</label>

                    <textarea name="travail_effectue"
                              class="form-control"
                              rows="3">{{ old('travail_effectue', $reparation->travail_effectue) }}</textarea>
                </div>

                {{-- Statut --}}
                <div class="mb-3">
                    <label class="form-label">Statut *</label>

                    <select name="statut" class="form-select" required>

                        @foreach ([
                            'recu' => 'Reçu',
                            'en_cours' => 'En cours',
                            'termine' => 'Terminé',
                            'livre' => 'Livré',
                            'annule' => 'Annulé'
                        ] as $valeur => $libelle)

                            <option value="{{ $valeur }}"
                                {{ old('statut', $reparation->statut) == $valeur ? 'selected' : '' }}>
                                {{ $libelle }}
                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- Dates --}}
                <div class="mb-3">
                    <label class="form-label">Date de dépôt *</label>

                    <input type="date"
                           name="date_depot"
                           class="form-control"
                           value="{{ old('date_depot', $reparation->date_depot?->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date de fin prévue</label>

                    <input type="date"
                           name="date_fin_prevue"
                           class="form-control"
                           value="{{ old('date_fin_prevue', $reparation->date_fin_prevue?->format('Y-m-d')) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Date de fin réelle</label>

                    <input type="date"
                           name="date_fin_reelle"
                           class="form-control"
                           value="{{ old('date_fin_reelle', $reparation->date_fin_reelle?->format('Y-m-d')) }}">
                </div>

                {{-- Coûts --}}
                <div class="mb-3">
                    <label class="form-label">Coût estimé (Ar) *</label>

                    <input type="number"
                           name="cout_estime"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="{{ old('cout_estime', $reparation->cout_estime) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Coût final (Ar)</label>

                    <input type="number"
                           name="cout_final"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="{{ old('cout_final', $reparation->cout_final) }}">
                </div>

                <button type="submit" class="btn btn-success">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('reparations.index') }}"
                   class="btn btn-secondary">
                    Annuler
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
