<?php
require_once "../connexion.php";
require_once '../service.php';
   $stmt = $pdo->query('SELECT id, nom, prenom, telephone, email, date_creation FROM utilisateur ORDER BY id DESC');
    $utilisateurs = $stmt->fetchAll();
    //var_dump($utilisateurs);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listes des utilisateurs | Gestion des Contacts</title>
</head>
<body>
    <h1>Listes  des utilisateurs</h1>
    <a href="./utilisateur_creation.php">Créer un utilisateur</a>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>email</th>
                <th>Telephone</th>
                <th>Date de création</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $key => $value): ?>
                <tr>
                    <td><?= $value['nom'] ?></td>
                    <td><?= $value['prenom'] ?></td>
                    <td><?= $value['email'] ?></td>
                    <td><?=   formaterTelephone($value['telephone']) ?></td>
                    <td><?php formatDate($value['date_creation']) ?></td>
                    <td>
                        <a href="./utilisateur_detail.php?id=<?= $value['id'] ?>">Voir</a>      
                        <a href="./utilisateur_modification.php?id=<?= $value['id'] ?>">Modifier</a>       
                        <a href="#">Supprimer</a>        
                </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>
</html>

