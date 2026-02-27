<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Filieres</title>
    <!-- Lien vers ton fichier CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Liste des Filieres</h1>

    <!-- Bouton Ajouter -->
    <a href="{{ route('filieres.create') }}" class="btn btn-add">
        Ajouter une filière
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Nombre de groupes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $filiere)
            <tr>
                <td>{{ $filiere->id }}</td>
                <td>{{ $filiere->nom }}</td>
                <td>{{ $filiere->nbr_groupe }}</td>
                <td>
                    <!-- Show -->
                    <a href="{{ route('filieres.show', $filiere->id) }}" class="btn btn-show">Show</a>

                    <!-- Edit -->
                    <a href="{{ route('filieres.edit', $filiere->id) }}" class="btn btn-edit">Edit</a>

                    <!-- Delete -->
                    <form action="{{ route('filieres.destroy', $filiere->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
