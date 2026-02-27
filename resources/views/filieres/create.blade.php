<h1>Ajouter une filière</h1>

<form action="{{ route('filieres.store') }}" method="POST">
    @csrf

    <label>Nom :</label>
    <input type="text" name="nom" required>
    <br><br>

    <label>Nombre de groupes :</label>
    <input type="number" name="nbr_groupe" required>
    <br><br>

    <button type="submit" style="background-color: green; color: white; padding:5px;">Ajouter</button>
</form>

<a href="{{ route('filieres.index') }}">Retour à la liste</a>