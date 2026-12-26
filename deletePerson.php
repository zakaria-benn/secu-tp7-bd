<?php
    // Récupérer l'id envoyé par formDelete.php (source : cours PHP page 91, TP7 page 40)
    $id = $_POST["valId"];

    // Paramètres de connexion au SGBD MySQL (source : cours BD page 86)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN) et instance PDO (source : cours BD page 86)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
    $pdo = new PDO($dsn, $user, $password);

    // Requête paramétrée de suppression (source : cours BD page 103)
    $sql  = "DELETE FROM PERSON WHERE id=:id";
    $stmt = $pdo->prepare($sql);

    // Exécution de la requête (source : cours BD page 103)
    $stmt->execute(["id"=>$id]);

    // Redirection vers la page principale (source : cours BD page 103)
    header('Location: index.php');
    exit;
?>
