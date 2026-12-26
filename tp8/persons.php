<?php
    // Paramètres de connexion et instance PDO (source : cours AJAX page 126)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
    $pdo = new PDO($dsn, $user, $password);

    // Récupérer la méthode de la requête et l'URL (source : cours AJAX page 126)
    $requestMethod = $_SERVER['REQUEST_METHOD'];
    $request       = $_SERVER['REQUEST_URI'];

    // Une méthode HTTP par opération CRUD (source : cours AJAX pages 121 et 122)
    switch ($requestMethod) {
        case 'GET':
            // Requête GET : récupérer la liste des personnes (source : cours AJAX page 127)
            $stmt = $pdo->query("SELECT * FROM PERSON");
            $data = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data[] = $row;
            }
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($data);
            break;

        case 'POST':
            // Requête POST : ajouter une personne (source : cours AJAX page 128)
            $nom    = $_POST['valNom'];
            $prenom = $_POST['valPrenom'];
            $points = $_POST['valPoints'];

            // Nouvel id = plus grand id + 1 (source : cours AJAX page 128)
            $stmt   = $pdo->query("SELECT max(id) FROM PERSON");
            $max_ID = $stmt->fetch(PDO::FETCH_ASSOC)['max(id)'];
            $new_ID = $max_ID + 1;

            $stmt = $pdo->prepare("INSERT INTO PERSON (id, nom, prenom, points) VALUES (?, ?, ?, ?)");
            $stmt->execute([$new_ID, $nom, $prenom, $points]);

            // 201 : ligne créée (source : cours AJAX pages 122 et 128)
            http_response_code(201);
            echo json_encode([['id' => $new_ID]]);
            break;

        case 'PUT':
            // Requête PUT : modifier la personne de la route /api/persons/<id> (source : cours AJAX page 129)
            if ($id) {
                // Avec PUT, les données sont lues dans le corps de la requête (source : cours AJAX page 129)
                $input  = json_decode(file_get_contents('php://input'), true);
                $nom    = $input['valNom'];
                $prenom = $input['valPrenom'];
                $points = $input['valPoints'];

                $stmt = $pdo->prepare("UPDATE PERSON SET nom=?, prenom=?, points=? where id=?");
                $stmt->execute([$nom, $prenom, $points, $id]);

                http_response_code(200);
                echo json_encode(['message' => 'Record Updated']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID is required']);
            }
            break;

        case 'DELETE':
            // Requête DELETE : supprimer une personne (source : cours AJAX page 130)
            if ($id) {
                $stmt = $pdo->prepare("DELETE FROM PERSON WHERE id = ?");
                $stmt->execute([$id]);
                http_response_code(200);
                echo json_encode(['message' => 'Person deleted']);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'ID is required']);
            }
            break;

        default:
            // Méthode non autorisée (source : cours AJAX page 131)
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            break;
    }
?>
