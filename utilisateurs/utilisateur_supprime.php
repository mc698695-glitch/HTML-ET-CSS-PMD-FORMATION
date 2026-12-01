<?php
session_start();

// 1. Connexion à la base de données
$dsn = 'mysql:host=localhost;dbname=gestion_contact;charset=utf8mb4';
$utilisateur = 'root';
$motDePasse = '';

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

// 2. Vérification de l'ID envoyé en POST
if (!empty($_POST['id']) && filter_var($_POST['id'], FILTER_VALIDATE_INT)) {
    $id = (int) $_POST['id'];

    try {
        // 3. Optionnel : récupérer l'enregistrement avant suppression pour afficher ses infos
        $selectStmt = $pdo->prepare(
            'SELECT id, nom, prenom, email, telephone, date_creation
             FROM contacts
             WHERE id = :id'
        );
        $selectStmt->execute(['id' => $id]);
        $element = $selectStmt->fetch();

        if (!$element) {
            echo "Aucun élément trouvé avec l'ID #{$id}.";
            exit;
        }

        // 4. Exécution de la requête de suppression
        $deleteStmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
        $deleteStmt->execute(['id' => $id]);

        if ($deleteStmt->rowCount() > 0) {
            echo "Élément supprimé avec succès :<br>";
            echo "Nom : " . htmlspecialchars($element['nom']) . "<br>";
            echo "Prénom : " . htmlspecialchars($element['prenom']) . "<br>";
            echo "Email : " . htmlspecialchars($element['email']) . "<br>";
            echo "Téléphone : " . htmlspecialchars($element['telephone']) . "<br>";
            echo "Date de création : " . htmlspecialchars($element['date_creation']);
        }
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
    }
} else {
    echo "ID invalide ou manquant.";
}