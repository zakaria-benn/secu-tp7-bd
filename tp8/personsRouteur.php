<?php
    // Récupérer l'URL de la requête (source : cours AJAX page 125)
    $request = $_SERVER['REQUEST_URI'];

    // Pas d'id par défaut, pour que persons.php puisse tester if ($id) sans erreur (source : cours AJAX pages 129 et 130)
    $id = null;

    // Gérer la route pour /api/persons/<id> (source : cours AJAX page 125)
    if (preg_match('/^\/secu-tp7-bd\/tp8\/api\/persons\/(\d+)$/', $request, $matches)) {
        // L'ID est dans $matches[1], passer l'ID à persons.php
        $id = $matches[1];
        include 'persons.php';
    } else if ($request == '/secu-tp7-bd/tp8/api/persons') {
        // Pour la route sans ID (récupérer ou ajouter des personnes)
        include 'persons.php';
    } else {
        // Route non trouvée (source : cours AJAX page 125)
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }
?>
