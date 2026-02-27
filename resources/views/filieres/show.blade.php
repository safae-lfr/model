<h1>Détails de la Filière</h1>
<!--objet $filiere passé par le controller.-->
<p><strong>ID :</strong> {{ $filiere->id }}</p>
<p><strong>Nom :</strong> {{ $filiere->nom }}</p>
<p><strong>Nombre de groupes :</strong> {{ $filiere->nbr_groupe }}</p>

<!-- Boutons pour naviguer -->

<a href="{{ route('filieres.index') }}" style="background-color: gray; color: white; padding: 5px; text-decoration:none;">Retour à la liste</a>
<a href="{{ route('filieres.edit', $filiere->id) }}" style="background-color: orange; color: white; padding: 5px; text-decoration:none;">Modifier</a>