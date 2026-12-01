<?php
$serveur = "localhost";
$base_de_donnees = "gestion_des_contacts";
$utilisateur = "root";
$mot_de_passe = "mohamed";

try {
    $pdo = new PDO(
        "mysql:host=$serveur;dbname=$base_de_donnees;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    //echo 'Connexion réussie';
} catch (PDOException $e) {
    echo $e->getMessage();
    die("Erreur de connexion à la base de données.");
}
