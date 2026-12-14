
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des appareils - INFO-REPAIR</title>
</head>
<body>

    <h1>Gestion des appareils</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form action="{{ route('appareils.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Type, marque, modèle ou numéro de série..."
            value="{{ $search ?? '' }}"
        >
        <button type="submit">Rechercher</button>
        <a href="{{ route('appareils.index') }}">Réinitialiser</a>
    </form>

    <p>
        <a href="{{ route('appareils.create') }}">+ Ajouter un appareil</a>
    </p>

    <p>Nombre de résultats : {{ $appareils->total() }}</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Propriétaire</th>
                <th>Type</th>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Numéro de série</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($appareils as $appareil)
                <tr>
                    <td>{{ $appareil->id }}</td>
                    <td>
                        {{ $appareil->client->nom }}
                        {{ $appareil->client->prenom }}
                    </td>
                    <td>{{ $appareil->type_appareil }}</td>
                    <td>{{ $appareil->marque }}</td>
                    <td>{{ $appareil->modele ?? 'Non renseigné' }}</td>
                    <td>{{ $appareil->numero_serie ?? 'Non renseigné' }}</td>
                    <td>
                        <a href="{{ route('appareils.show', $appareil) }}">Voir</a>
                        |
                        <a href="{{ route('appareils.edit', $appareil) }}">Modifier</a>
                        |
                        <form
                            action="{{ route('appareils.destroy', $appareil) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Confirmer la suppression ?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Aucun appareil enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $appareils->links() }}

</body>
</html>
