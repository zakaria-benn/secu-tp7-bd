<?php
    // Récupérer les valeurs envoyées par formAdd.php (source : cours PHP page 91, TP7 page 32)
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

    // La colonne id n'est pas auto-incrémentée : on calcule max(id)+1 (source : cours AJAX page 128)
    $stmt = $pdo->query("SELECT max(id) FROM PERSON");
    $max_ID = $stmt->fetch(PDO::FETCH_ASSOC)['max(id)'];
    $new_ID = $max_ID + 1;

    // Requête paramétrée d'insertion (source : cours BD page 92, cours AJAX page 128)
    $sql  = "INSERT INTO PERSON (id, nom, prenom, points) VALUES(:id, :nom, :prenom, :points)";
    $stmt = $pdo->prepare($sql);

    // Exécution de la requête (source : cours BD page 92)
    $stmt->execute(["id"=>$new_ID, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

    // Redirection vers la page principale (source : cours BD page 94)
    header('Location: index.php');
    exit;
?>
