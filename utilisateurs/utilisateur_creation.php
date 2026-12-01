<?php
require_once "../connexion.php";
require_once "../service.php";
$nom = "";
$prenom = "";
$email = "";
$telephone="";
  $enregistre = false;
  $erreur="";

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_inscription_utilisateur'])) {
    $nom = securite($_POST['nom']);
    $prenom = securite($_POST['prenom']);
    $email = securite($_POST['email']);
    $mot_de_passe = securite($_POST['mot_de_passe']);
    $telephone = securite($_POST['telephone']);

        // Vérification du nom
    if ($nom === '' || !preg_match("/^[\p{L} '’-]{2,50}$/u", $nom)) {
        $erreur = "Veuillez saisir un nom valide.";
    }
    // Vérification du prénom
    elseif ($prenom === '' || !preg_match("/^[\p{L} '’-]{2,50}$/u", $prenom)) {
        $erreur = "Veuillez saisir un prénom valide.";
    }
    // Vérification de l'adresse email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Veuillez saisir une adresse email valide.";
    }
    // Vérification de telephone
    elseif (!verifierTelephoneSenegal($telephone)) {
        $erreur = "Veuillez saisir le numero de telephone valide.";
    }
    // Vérification du mot de passe
    elseif (strlen($mot_de_passe) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    }
    // Si toutes les valeurs sont valides
    else {
        // Hacher le mot de passe
        $motDePasseHache = password_hash(
            $mot_de_passe,
            PASSWORD_DEFAULT
        );
         $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, telephone) 
         VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone)";
        $stmt = $pdo->prepare($sql);
    try{

    
       $enregistre= $stmt->execute([
            ':nom'            => $nom,
            ':prenom'         => $prenom,
            ':email'          => $email,
            ':mot_de_passe'   => $mot_de_passe,
            ':telephone'      => $telephone,
        ]);
    }catch(PDOException $e){
        $erreur ="Erreur : "; $e->getMessage();
    }

        if($enregistre){
            header('Location: utilisateur_list.php?success=1');
            exit;
        }else{
         $erreur = "Insertion echoue.";   
        }
    }
    

}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un utilisateur | Gestion des Contacts</title>
</head>
<body>
    <h1>Créer un utilisateur</h1>
    <a href="./utilisateur_list.php">Retour</a>    <!-- Affichage du message d'erreur -->
    <?php if ($erreur !== ''): ?>
        <p style="color: red;">
            <?= securite($erreur) ?>
        </p>
    <?php endif; ?>
    <!-- Affichage des informations validées -->
    <?php if ($enregistre): ?>
        <h2>Inscription validée</h2>
        <p>Nom :     <?= $nom ?></p>
        <p>Prénom :  <?= $prenom ?></p>
        <p>Email :   <?= $email ?></p>
        <p>Le mot de passe a été haché avec succès.</p>
    <?php endif; ?>
    <hr>

   <fieldset>
        <!-- Formulaire d'inscription -->
    <form method="post" action="">
        <label for="nom">Nom *</label>
        <input
            type="text"
            id="nom"
            name="nom"
            minlength="2"
            maxlength="50"
            required
            value="<?= $nom ?>"
        >
        <br><br>
        <label for="prenom">Prénom *</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            minlength="2"
            maxlength="50"
            required
            value="<?= $prenom ?>"
        >
        <br><br>
        <label for="email">Email *</label>
        <input
            type="email"
            id="email"
            name="email"
            maxlength="254"
            required
            value="<?= $email ?>"
        >
        <br><br>
        <label for="mot_de_passe">Mot de passe *</label>
        <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            minlength="6"
            maxlength="50"
            value="<?= $mot_de_passe ?>"
            required
        >
        <br><br>
        <label for="telephone">Téléphone *</label>
        <input
            type="text"
            id="telephone"
            name="telephone"
            minlength="2"
            maxlength="72"
            value="<?= $telephone ?>"
            required />
        <!-- Identification du formulaire -->
        <button
            type="submit"
            name="form_inscription_utilisateur"
            value="1"
        >
            Envoyer
        </button>
    </form>
   </fieldset>
</body>
</html>

