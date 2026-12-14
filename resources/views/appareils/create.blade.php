
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter un appareil</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('appareils.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="client_id">Client</label>
            <select name="client_id" id="client_id" class="form-control" required>
                <option value="">-- Sélectionner un client --</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}"
                        {{ old('client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->nom }} {{ $client->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="type_appareil">Type d'appareil</label>
            <input type="text" name="type_appareil" id="type_appareil"
                class="form-control" value="{{ old('type_appareil') }}" required>
        </div>

        <div class="mb-3">
            <label for="marque">Marque</label>
            <input type="text" name="marque" id="marque"
                class="form-control" value="{{ old('marque') }}" required>
        </div>

        <div class="mb-3">
            <label for="modele">Modèle</label>
            <input type="text" name="modele" id="modele"
                class="form-control" value="{{ old('modele') }}">
        </div>

        <div class="mb-3">
            <label for="numero_serie">Numéro de série</label>
            <input type="text" name="numero_serie" id="numero_serie"
                class="form-control" value="{{ old('numero_serie') }}">
        </div>

        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" id="description"
                class="form-control">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Enregistrer l'appareil
        </button>

        <a href="{{ route('appareils.index') }}" class="btn btn-secondary">
            Annuler
        </a>
    </form>
</div>
@endsection
