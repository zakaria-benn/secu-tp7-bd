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

    // Lire toutes les personnes et les mettre dans un tableau (source : cours AJAX page 127)
    $stmt = $pdo->query("SELECT * FROM PERSON");
    $data = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = $row;
    }

    // Encoder le tableau en JSON lisible (source : cours PHP pages 131 et 132)
    $json = json_encode($data, JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html>
    <head>
        <!-- Encodage et titre de la page (source : cours HTML page 130) -->
        <meta charset="UTF-8">
        <title>Console Tableau</title>
    </head>
    <body>
        <!-- Afficher le JSON dans une balise pre (source : cours PHP page 132) -->
        <?php echo "<pre>".$json."</pre>"; ?>

        <!-- Lien de retour vers la page principale (source : cours HTML page 89, TP7 page 44) -->
        <a href="index.php">Retour</a>
    </body>
</html>
