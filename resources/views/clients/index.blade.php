
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des clients - INFO-REPAIR</title>
</head>

<body>

    <h1>Gestion des clients</h1>

    <p>Bienvenue dans le module de gestion des clients.</p>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    @if(session('error'))
        <p style="color:red">
            {{ session('error') }}
        </p>
    @endif

    <hr>

    <h3>Rechercher un client</h3>

    <form action="{{ route('clients.index') }}" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Nom, prénom, téléphone ou email..."
            value="{{ $search ?? '' }}"
        >

        <button type="submit">Rechercher</button>

        <a href="{{ route('clients.index') }}">
            Réinitialiser
        </a>

    </form>

    <br>

    <a href="{{ route('clients.create') }}">
        + Ajouter un nouveau client
    </a>

    <br><br>

    <h3>Liste des clients</h3>

    <p>
        Nombre de résultats :
        {{ $clients->total() }}
    </p>

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($clients as $client)

                <tr>
                    <td>{{ $client->id }}</td>
                    <td>{{ $client->nom }}</td>
                    <td>{{ $client->prenom }}</td>
                    <td>{{ $client->telephone }}</td>
                    <td>{{ $client->email ?? 'Non renseigné' }}</td>

                    <td>

                        <a href="{{ route('clients.show', $client) }}">
                            Voir
                        </a>

                        |

                        <a href="{{ route('clients.edit', $client) }}">
                            Modifier
                        </a>

                        |

                        <form
                            action="{{ route('clients.destroy', $client) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Confirmer la suppression de ce client ?')"
                        >

                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Supprimer
                            </button>

                        </form>

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        Aucun client trouvé.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <br>

    {{ $clients->links() }}

</body>
</html>
