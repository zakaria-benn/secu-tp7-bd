<!DOCTYPE html>
<html>
    <head>
        <!-- Encodage et titre de la page (source : cours HTML page 130) -->
        <meta charset="UTF-8">
        <title>Modifier une personne</title>
    </head>
    <body>
        <!-- Formulaire envoyé en POST vers updatePerson.php (source : cours PHP page 91) -->
        <!-- Noms et id imposés par l'énoncé (source : TP7 page 36) -->
        <form action="updatePerson.php" method="POST">
            <label>id:</label>
            <input type="text" name="valId" id="form_id"/><br/>

            <label>Nom:</label>
            <input type="text" name="valNom" id="form_nom"/><br/>

            <label>Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom"/><br/>

            <label>Points:</label>
            <input type="text" name="valPoints" id="form_points"/><br/>

            <!-- Bouton d'envoi du formulaire (source : cours PHP page 84) -->
            <input type="submit" value="Edit" />
        </form>

        <!-- Lien de retour vers la page principale (source : cours HTML page 89, TP7 page 44) -->
        <a href="index.php">Annuler</a>
    </body>
</html>
