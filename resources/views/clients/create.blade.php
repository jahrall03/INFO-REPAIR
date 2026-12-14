
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un client - INFO-REPAIR</title>
</head>
<body>
    <h1>Enregistrer un nouveau client</h1>

    @if($errors->any())
        <ul style="color: red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('clients.store') }}" method="POST">
        @csrf

        <label>Nom :</label><br>
        <input type="text" name="nom" value="{{ old('nom') }}" required>
        <br><br>

        <label>Prénom :</label><br>
        <input type="text" name="prenom" value="{{ old('prenom') }}" required>
        <br><br>

        <label>Téléphone :</label><br>
        <input type="text" name="telephone" value="{{ old('telephone') }}" required>
        <br><br>

        <label>Email :</label><br>
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        <label>Adresse :</label><br>
        <textarea name="adresse">{{ old('adresse') }}</textarea>
        <br><br>

        <button type="submit">Enregistrer le client</button>
    </form>

    <br>
    <a href="{{ route('clients.index') }}">Retour à la liste</a>
</body>
</html>
