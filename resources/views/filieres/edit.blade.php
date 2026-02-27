<h1>Modifier une filière</h1>

<form action="{{ route('filieres.update', $filiere->id) }}" method="POST">
    @csrf
    @method('PUT') <!--pour que Laravel sache que c’est une mise à jour.-->

    <label>Nom :</label>
    <input type="text" name="nom" value="{{ $filiere->nom }}" required>
    <br><br>

    <label>Nombre de groupes :</label>
    <input type="number" name="nbr_groupe" value="{{ $filiere->nbr_groupe }}" required>
    <br><br>

    <button type="submit" style="background-color: orange; color: white;">Mettre à jour</button>
</form>

<a href="{{ route('filieres.index') }}" style="background-color: gray; color: white; padding: 5px; text-decoration:none;">Retour à la liste</a>