// ===== Lire les données : GET /api/persons =====

// La logique AJAX pour récupérer les personnes (source : cours AJAX pages 71 à 75)
function actualiser(){
    // Etape 1 : instancier l'objet XMLHttpRequest (source : cours AJAX page 72)
    httpRequest = new XMLHttpRequest();
    // Etape 2 : méthode GET sur la route /api/persons (source : cours AJAX pages 73 et 123)
    httpRequest.open('GET', 'api/persons');
    // Etape 3 : fonction à exécuter quand la réponse arrive (source : cours AJAX page 74)
    httpRequest.onreadystatechange = doGetPersons;
    // Etape 4 : envoyer la requête (source : cours AJAX page 75)
    httpRequest.send();
}

// Ce que je fais quand la réponse arrive (source : cours AJAX page 79)
function doGetPersons(){
    // La requête est terminée et la réponse est bien reçue (source : cours AJAX page 79)
    if (httpRequest.readyState === XMLHttpRequest.DONE) {
        if (httpRequest.status === 200) {
            // Parser le texte JSON en tableau JS (source : cours AJAX pages 62 et 79)
            persons = JSON.parse(httpRequest.responseText);

            // Vider le tableau avant de remettre les lignes (source : cours JavaScript page 105)
            document.getElementById('tbody_persons').innerHTML = "";

            // Parcourir le tableau avec for..of et insérer chaque ligne (source : cours JavaScript page 44, cours AJAX page 79)
            total = 0;
            for (person of persons) {
                doInsert(person.id, person.nom, person.prenom, person.points);
                // Après JSON.parse, points est déjà un nombre (source : cours AJAX page 62)
                total = total + person.points;
            }

            // Afficher le nombre de lignes et le total (source : cours JavaScript page 44)
            document.getElementById('nb_lignes').innerHTML = persons.length + " ligne(s)";
            document.getElementById('total_points').innerHTML = "Total point(s)= " + total;

            // Données brutes pour la Console Tableau (source : cours JavaScript page 40)
            document.getElementById('texte_json').innerHTML = JSON.stringify(persons);
        } else {
            // Données non reçues (source : cours AJAX page 79)
            alert('Petit soucis');
        }
    }
}

// Ajouter une ligne à la fin du tbody (source : cours JavaScript page 105)
function doInsert(id, nom, prenom, points){
    ligne = "<tr>"
          + "<td>" + id + "</td>"
          + "<td>" + nom + "</td>"
          + "<td>" + prenom + "</td>"
          + "<td>" + points + "</td>"
          + "</tr>";
    tbody = document.getElementById('tbody_persons');
    tbody.innerHTML = tbody.innerHTML + ligne;
}


// ===== Ajouter : POST /api/persons =====

function doAdd(){
    // Lire les valeurs saisies dans les champs du formulaire
    nom    = document.getElementById('form_nom').value;
    prenom = document.getElementById('form_prenom').value;
    points = document.getElementById('form_points').value;

    httpRequest = new XMLHttpRequest();
    // Méthode POST sur /api/persons pour le INSERT (source : cours AJAX pages 121 et 123)
    httpRequest.open('POST', 'api/persons');
    // Envoyer les données au format formulaire pour que PHP les lise dans $_POST (source : cours AJAX page 128)
    httpRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    httpRequest.onreadystatechange = doReponse;
    // Pour insérer, les données font partie du corps : send(data) (source : cours AJAX page 75)
    // encodeURIComponent protège les caractères spéciaux comme & ou +
    data = "valNom=" + encodeURIComponent(nom)
         + "&valPrenom=" + encodeURIComponent(prenom)
         + "&valPoints=" + encodeURIComponent(points);
    httpRequest.send(data);
}


// ===== Modifier : PUT /api/persons/<id> =====

function doUpdate(){
    // Lire les valeurs saisies dans les champs du formulaire
    id     = document.getElementById('form_update_id').value;
    nom    = document.getElementById('form_update_nom').value;
    prenom = document.getElementById('form_update_prenom').value;
    points = document.getElementById('form_update_points').value;

    httpRequest = new XMLHttpRequest();
    // Méthode PUT sur /api/persons/<id> pour le UPDATE (source : cours AJAX pages 121 et 123)
    httpRequest.open('PUT', 'api/persons/' + id);
    httpRequest.onreadystatechange = doReponse;
    // persons.php lit le corps en JSON avec json_decode (source : cours AJAX page 129)
    // Transformer l'objet en texte JSON (source : cours JavaScript page 40)
    data = JSON.stringify({valNom: nom, valPrenom: prenom, valPoints: points});
    httpRequest.send(data);
}


// ===== Supprimer : DELETE /api/persons/<id> =====

function doDelete(){
    // Lire les valeurs saisies dans les champs du formulaire
    id = document.getElementById('form_delete_id').value;

    httpRequest = new XMLHttpRequest();
    // Méthode DELETE sur /api/persons/<id> (source : cours AJAX pages 121, 123 et 130)
    httpRequest.open('DELETE', 'api/persons/' + id);
    httpRequest.onreadystatechange = doReponse;
    httpRequest.send();
}


// Réponse de l'ajout, de la modification ou de la suppression
function doReponse(){
    if (httpRequest.readyState === XMLHttpRequest.DONE) {
        // 201 pour POST, 200 pour PUT et DELETE (source : cours AJAX page 122) ; || = OU logique (source : cours JavaScript page 41)
        if (httpRequest.status === 201 || httpRequest.status === 200) {
            cacher();
            // Recharger le tableau sans recharger la page (source : cours AJAX page 70)
            actualiser();
        } else {
            alert('Petit soucis');
        }
    }
}


// ===== Afficher / cacher les blocs =====

// Afficher un seul bloc en changeant son style display (source : cours JavaScript page 94, cours CSS page 62)
function afficher(idBloc){
    cacher();
    document.getElementById(idBloc).style.display = "block";
}

// Cacher tous les blocs avec display none (source : cours JavaScript page 94)
function cacher(){
    document.getElementById('bloc_add').style.display = "none";
    document.getElementById('bloc_update').style.display = "none";
    document.getElementById('bloc_delete').style.display = "none";
    document.getElementById('bloc_console').style.display = "none";
}

// Appel de la fonction pour charger les données dès l'ouverture de la page (source : cours JavaScript page 45)
actualiser();
