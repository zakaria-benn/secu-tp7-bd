<?php
    // Paramètres de connexion au SGBD MySQL (source : cours BD page 86)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN) et instance PDO (source : cours BD page 86)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
    $pdo = new PDO($dsn, $user, $password);

    // Lire toutes les personnes de la table PERSON (source : cours BD page 86)
    $stmt = $pdo->query("SELECT * FROM PERSON");

    // Compteurs pour le pied du tableau : nombre de lignes et total des points (source : TP7 page 43)
    $nbLignes = 0;
    $total    = 0;
?>
<!DOCTYPE html>
<html>
    <head>
        <!-- Encodage, titre et feuille de style externe (source : cours HTML page 130, cours CSS page 21) -->
        <meta charset="UTF-8">
        <title>Gestion Persons</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>
    <body>
        <!-- Conteneur sémantique du contenu principal (source : cours HTML page 125) -->
        <main>
            <!-- Tableau structuré avec thead et tbody (source : cours HTML page 118) -->
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Récupérer et afficher les résultats, une ligne par personne (source : cours BD page 86)
                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        // Compter la ligne et additionner les points (source : cours PHP page 66)
                        $nbLignes++;
                        $total = $total + $row['points'];
                    ?>
                        <tr>
                            <td><?php echo $row['id']?></td>
                            <td><?php echo $row['nom']?></td>
                            <td><?php echo $row['prenom']?></td>
                            <td><?php echo $row['points']?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>

            <!-- Pied du tableau : nombre de lignes et total des points (source : TP7 page 43) -->
            <div id="pied">
                <span><?php echo $nbLignes?> ligne(s)</span>
                <span>Total point(s)= <?php echo $total?></span>
            </div>

            <!-- Liens vers les autres pages de l'application (source : cours HTML page 89, TP7 page 44) -->
            <div id="boutons">
                <a class="btn" id="btn_console" href="dataJson.php">Console Tableau</a>
                <a class="btn" id="btn_supprimer" href="formDelete.php">Supprimer</a>
                <a class="btn" id="btn_modifier" href="formUpdate.php">Modifier</a>
                <a class="btn" id="btn_ajouter" href="formAdd.php">Ajouter</a>
            </div>
        </main>
    </body>
</html>
