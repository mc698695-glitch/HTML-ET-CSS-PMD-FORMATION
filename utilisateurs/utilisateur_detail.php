<?php
require_once "../connexion.php";
require_once "../service.php";
if(!empty($_GET['id'])){
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare('SELECT id, nom, prenom, telephone, date_creation, email FROM utilisateur WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Affichage d'un utilisateur | Gestion des Contacts</title>
</head>
<body>
    <h1>Afficher l'utilisateur</h1>
     <a href="./utilisateur_list.php">Retour</a> 
      <a href="./utilisateur_modification.php">Modifier</a> 
<hr>
     <label for="">Nom:            <?= $user['nom']           ?? "Non définie" ?> </label> <br>
     <label for="">Prénom:          <?= $user['prenom']       ?? "Non définie" ?> </label> <br>
     <label for="">Email:          <?= $user['email']         ?? "Non définie" ?> </label> <br>
     <label for="">Téléphone:      <?=  formaterTelephone($user['telephone'])   ?? "Non définie" ?> </label> <br>
     <label for="">Date de création:      <?php  formatDate($user['date_creation'])     ?? "Non définie" ?> </label> <br>
   
</body>
</html>

