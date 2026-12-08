<?php
session_start();

require_once "../connexion.php";
require_once "../service.php";

$redirectUrl = "./utilisateur_modifier.php";

// Vérifier que la requête arrive bien en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash'] = [
        'name'    => 'suppression',
        'type'    => 'danger',
        'message' => 'Méthode non autorisé.',
    ];
    header('Location: ' . $redirectUrl);
    exit;
}

// Valider l'ID envoyé dans le formulaire
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($id === false || $id === null) {
    $_SESSION['flash'] = [
        'name'    => 'suppression',
        'type'    => 'danger',
        'message' => 'Identifiant invalide.',
    ];
    header('Location: ' . $redirectUrl);
    exit;
}

try {
    // 1. Vérifier que l'enregistrement existe (et récupérer ses infos pour le message)
    $selectStmt = $pdo->prepare(
        'SELECT id, nom, prenom, email
         FROM utilisateur
         WHERE id = :id
         LIMIT 1'
    );
    $selectStmt->execute([':id' => $id]);
    $utilisateur = $selectStmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur) {
        $_SESSION['flash'] = [
            'name'    => 'suppression',
            'type'    => 'danger',
            'message' => "Aucun utilisateur trouvé avec cet identifiant.",
        ];
        header('Location: ' . $redirectUrl);
        exit;
    }

    // 2. Supprimer l'élément en base de données
    $deleteStmt = $pdo->prepare('DELETE FROM utilisateur WHERE id = :id');
    $deleteStmt->execute([':id' => $id]);

    if ($deleteStmt->rowCount() > 0) {
        $_SESSION['flash'] = [
            'name'    => 'suppression',
            'type'    => 'success',
            'message' => sprintf(
                "L'utilisateur %s %s (%s) a été supprimé avec succès.",
                htmlspecialchars($utilisateur['prenom'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($utilisateur['nom'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($utilisateur['email'], ENT_QUOTES, 'UTF-8')
            ),
        ];
    } else {
        $_SESSION['flash'] = [
            'name'    => 'suppression',
            'type'    => 'danger',
            'message' => "La suppression n'a pas pu être effectuée.",
        ];
    }
} catch (PDOException $e) {
    error_log('Erreur suppression utilisateur : ' . $e->getMessage());
    $_SESSION['flash'] = [
        'name'    => 'suppression',
        'type'    => 'danger',
        'message' => "Erreur lors de la suppression en base de données.",
    ];
}

header('Location: ' . $redirectUrl);
exit;