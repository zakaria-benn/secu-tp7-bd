<?php
    // Récupérer les valeurs envoyées par formUpdate.php (source : cours PHP page 91, TP7 page 36)
    $id     = $_POST["valId"];
    $nom    = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    // Paramètres de connexion au SGBD MySQL (source : cours BD page 86)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN) et instance PDO (source : cours BD page 86)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
    $pdo = new PDO($dsn, $user, $password);

    // Requête paramétrée de mise à jour (source : cours BD page 98)
    $sql  = "UPDATE PERSON SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
    $stmt = $pdo->prepare($sql);

    // Exécution de la requête (source : cours BD page 98)
    $stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

    // Redirection vers la page principale (source : cours BD page 99)
    header('Location: index.php');
    exit;
?>
