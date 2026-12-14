
@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4">Modifier un appareil</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('appareils.update', $appareil->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Client</label>

            <select name="client_id" class="form-control" required>
                <option value="">Sélectionner un client</option>

                @foreach ($clients as $client)
                    <option value="{{ $client->id }}"
                        {{ old('client_id', $appareil->client_id) == $client->id ? 'selected' : '' }}>
                        {{ $client->nom }} {{ $client->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Type d'appareil</label>
            <input type="text" name="type_appareil"
                   class="form-control"
                   value="{{ old('type_appareil', $appareil->type_appareil) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Marque</label>
            <input type="text" name="marque"
                   class="form-control"
                   value="{{ old('marque', $appareil->marque) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Modèle</label>
            <input type="text" name="modele"
                   class="form-control"
                   value="{{ old('modele', $appareil->modele) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Numéro de série</label>
            <input type="text" name="numero_serie"
                   class="form-control"
                   value="{{ old('numero_serie', $appareil->numero_serie) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control">{{ old('description', $appareil->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Enregistrer les modifications
        </button>

        <a href="{{ route('appareils.index') }}"
           class="btn btn-secondary">
            Annuler
        </a>

    </form>
</div>

@endsection
