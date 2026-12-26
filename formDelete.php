<!DOCTYPE html>
<html>
    <head>
        <!-- Encodage et titre de la page (source : cours HTML page 130) -->
        <meta charset="UTF-8">
        <title>Supprimer une personne</title>
    </head>
    <body>
        <!-- Formulaire envoyé en POST vers deletePerson.php (source : cours PHP page 91) -->
        <!-- Nom et id imposés par l'énoncé (source : TP7 page 40) -->
        <form action="deletePerson.php" method="POST">
            <label>id:</label>
            <input type="text" name="valId" id="form_id"/><br/>

            <!-- Bouton d'envoi du formulaire (source : cours PHP page 84) -->
            <input type="submit" value="Supprimer" />
        </form>

        <!-- Lien de retour vers la page principale (source : cours HTML page 89, TP7 page 44) -->
        <a href="index.php">Annuler</a>
    </body>
</html>
