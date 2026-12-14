
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Modifier les informations du client</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clients.update', $client->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>

            <input type="text"
                   name="nom"
                   class="form-control"
                   value="{{ old('nom', $client->nom) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom</label>

            <input type="text"
                   name="prenom"
                   class="form-control"
                   value="{{ old('prenom', $client->prenom) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Téléphone</label>

            <input type="text"
                   name="telephone"
                   class="form-control"
                   value="{{ old('telephone', $client->telephone) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $client->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Adresse</label>

            <textarea name="adresse"
                      class="form-control"
                      rows="3">{{ old('adresse', $client->adresse) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Enregistrer les modifications
        </button>

        <a href="{{ route('clients.index') }}"
           class="btn btn-secondary">
            Annuler
        </a>

    </form>

</div>

@endsection
