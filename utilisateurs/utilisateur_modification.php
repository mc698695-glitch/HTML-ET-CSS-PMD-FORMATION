<?php
session_start();

require_once "../connexion.php";
require_once "../service.php";

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare('SELECT id, nom, prenom, telephone, date_creation, email, mot_de_passe FROM utilisateur WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_modification_informations'])) {
    $nom = securite($_POST['nom']);
    $prenom = securite($_POST['prenom']);
    $erreur_informations = false;

    if (strlen($nom) <= 1) {
        $_SESSION['flash'] = [
            "name" => "informations",
            'type'    => 'danger',
            'message' => "Le nom doit contenir au moins 2 caractères."
        ];
        $erreur_informations = true;
    }

    if (strlen($prenom) <= 1) {
        $_SESSION['flash'] = [
            "name" => "informations",
            'type'    => 'danger',
            'message' => "Le prénom doit contenir au moins 2 caractères."

        ];
        $erreur_informations = true;
    }
    if (!$erreur_informations) {

        $sql = "UPDATE utilisateur SET nom =:nom, prenom = :prenom WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        try {


            if ($stmt->execute([
                ':id' => $id,
                ':nom' => $nom,
                ':prenom' => $prenom
            ])) {
                $_SESSION['flash'] = [
                    "name" => "informations",
                    'type'    => 'success',
                    'message' => "Modification réussie.",
                ];
                header('Location: utilisateur_modification.php?id=' . $user['id']);
                exit;
            }
        } catch (PDOException $e) {
            $erreur = "Erreur : ";
            $e->getMessage();
            $erreur = "Modification échoué.";
            $_SESSION['flash'] = [
                "name" => "informations",
                'type'    => 'danger',
                'message' => "Modification échoué. Erreur:" . $e->getMessage(),
            ];
        }
    }
}
$modifier = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_modification_email'])) {
    $email = securite($_POST['email']);

    if (empty($email)) {
        $_SESSION['flash'] = [
            "name" => "email",
            'type'    => 'danger',
            'message' => "Veuillez saisir l'adresse email."
        ];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['flash'] = [
            "name" => "email",
            'type'    => 'danger',
            'message' => "Le format de la nouvelle adresse e-mail est invalide.",
        ];
        //$erreur = "Le format de la nouvelle adresse e-mail est invalide.";
    } elseif ($email === $user['email']) {

        $_SESSION['flash'] = [
            "name" => "email",
            'type'    => 'danger',
            'message' => "La nouvelle adresse e-mail est identique à l'actuelle.",
        ];
        //$erreur = "La nouvelle adresse e-mail est identique à l'actuelle.";
    } else {

        $checkStmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = ? AND id != ?");
        $checkStmt->execute([$email, $user['id']]);

        if ($checkStmt->fetch()) {
            $_SESSION['flash'] = [
            "name" => "email",
            'type'    => 'danger',
            'message' => "Cette adresse e-mail est déjà utilisée par un autre compte.",
        ];
            //$erreur = "Cette adresse e-mail est déjà utilisée par un autre compte.";
        } else {
            $updateStmt = $pdo->prepare("UPDATE utilisateur SET email = ? WHERE id = ?");


            if ($updateStmt->execute([$email, $user['id']])) {
                    $_SESSION['flash'] = [
                "name" => "email",
                'type'    => 'success',
                'message' => "Votre adresse e-mail a été mise à jour avec succès !",
            ];
                //$message = "Votre adresse e-mail a été mise à jour avec succès !";
                $user['email'] = $email;

                $modifier = true;
            } else {
                    $_SESSION['flash'] = [
                "name" => "email",
                'type'    => 'danger',
                'message' => "Une erreur est survenue lors de la mise à jour.",
            ];
                //$erreur = "Une erreur est survenue lors de la mise à jour.";
            }
        }
    }
    header('Location: utilisateur_modification.php?id=' . $user['id']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_modification_telephone'])) {

    $telephoneFormatter = securite($_POST['telephone']);
    $telephone = str_replace(' ','', $telephoneFormatter);
    $erreurTelephone = false;

    if (empty($telephone)) {
        $erreurTelephone = true;
        $_SESSION['flash'] = [
            'name'    => 'telephone',
            'type'    => 'danger',
            'message' => 'Veuillez saisir le numéro de téléphone.'
        ];
    }

    if (!preg_match('/^\+?[0-9]{9,15}$/', $telephone)) {
        $erreurTelephone = true;
         $_SESSION['flash'] = [
            'name'    => 'telephone',
            'type'    => 'danger',
            'message' => 'Le format du numéro de téléphone est invalide.']; 
    }

    if ($telephone ===  str_replace(' ', '',$user['telephone'])) {
        $erreurTelephone = true;
        $_SESSION['flash'] = [
            'name'    => 'telephone',
            'type'    => 'danger',
            'message' => "Le nouveau numéro de téléphone est identique à l'actuel."
        ];

    }
    
    

    $checkStmt = $pdo->prepare('SELECT id FROM utilisateur WHERE telephone = ? AND id != ?');
    $checkStmt->execute([$telephone, $user['id']]);

    if ($checkStmt->rowCount() > 0) {
         $_SESSION['flash'] = [
            'name'    => 'telephone',
            'type'    => 'danger',
            'message' => 'Ce numéro de téléphone est déjà utilisé par un autre compte.',
        ];
        //$erreur = 'Ce numéro de téléphone est déjà utilisé par un autre compte.';
    }

    if (!$erreurTelephone) {
        $updateStmt = $pdo->prepare('UPDATE utilisateur SET telephone = ? WHERE id = ?');
        if ($updateStmt->execute([$telephone, $user['id']])) {
            $user['telephone'] = $telephone;
            $_SESSION['flash'] = [
                'name'    => 'telephone',
                'type'    => 'success',
                'message' => 'Votre numéro de téléphone a bien été mis à jour.'
            ];
        } else {
            $erreur = 'Une erreur est survenue lors de la mise à jour.';
        }
    }
}
$erreurMotDePasse = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_modification_mot_de_passe'])) {

    $motDePasseActuel     = $_POST['mot_de_passe'];
    $nouveauMotDePasse    = $_POST['nouveau_mot_de_passe'];
    $confirmationMotPasse = $_POST['mot_de_passe_de_confirmation'];

    $erreurMotDePasse = false;
     if ($motDePasseActuel === '' || $nouveauMotDePasse === '' || $confirmationMotPasse === ''){
        $erreurMotDePasse = true;
        $_SESSION['flash'] = [
            "name" => "mot de passe",
            'type'    => 'danger',
            'message' => "Veuillez saisir le mot de passe."
        ];
    
    }
     
    if (!$nouveauMotDePasse == $user['mot_de_passe']) {
        $erreurMotDePasse = true;
        $_SESSION['flash'] = [
            "name" => "mot de passe",
            'type'    => 'danger',
            'message' => "Le mot de passe actuel correspond à l'ancien mot de passe.",
        ];
        $erreurMotDePasse = "Le mot de passe actuel correspond à l'ancien mot de passe.";
    }

    if (strlen($nouveauMotDePasse) <= 6) {
        $_SESSION['flash'] = [
            "name" => "mot de passe",
            'type'    => 'danger',
            'message' => "Le nouveau mot de passe doit contenir au moins 6 caractères.",
        ];
        $erreurMotDePasse = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
    }

    if ($nouveauMotDePasse !== $confirmationMotPasse) {
        $_SESSION['flash'] = [
            "name" => "mot de passe",
            'type'    => 'danger',
            'message' => "La confirmation du mot de passe ne correspond pas.",
        ];
        $erreurMotDePasse = true;
    }

      
      if (!$erreurMotDePasse) {

        $sql = "UPDATE utilisateur SET mot_de_passe = :mot_de_passe WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'mot_de_passe' => $nouveauMotDePasse,
            'id'           => $user['id']
        ]);

        $user['mot_de_passe'] = $nouveauMotDePasse;

          $_SESSION['flash'] = [
            "name" => "mot_de_passe",
            'type'    => 'success',
            'message' => "Votre mot de passe a bien été modifié  .",
        ];
    }
    header('Location: utilisateur_modification.php?id=' . $user['id']);
    exit;
}
// 3. Récupération puis suppression de l'alerte (affichée après redirection)
$flash = null;
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier l'utilisateur | Gestion des Contacts</title>
</head>
<style>
    body {
        font-family: sans-serif;
        max-width: 480px;
        margin: 40px auto;
        padding: 0 16px;
    }

    .alerte {
        padding: 12px 16px;
        margin-bottom: 16px;
        border-radius: 6px;
    }

    .alerte-success {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }

    .alerte-danger {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }

    .champ {
        margin-bottom: 12px;
    }

    label {
        display: block;
        margin-bottom: 4px;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
    }

    button {
        padding: 10px 16px;
        cursor: pointer;
    }
</style>

<body>
    <?php if ($user): ?>
        <h1>Modifier un utilisateur</h1>
        <a href="./utilisateur_modifier.php">Retour</a>
        <hr>
        <?php if ($flash != null && $flash['name'] == 'informations'): ?>
            <div class="alerte alerte-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <h1>Modifier les informations</h1>

        <fieldset>
            <form method="post" action="">
                <label for="nom">Nom *</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= $user['nom'] ?>">
                <br><br>
                <label for="prenom">Prénom *</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value="<?= $user['prenom'] ?>" />
                <!-- Identification du formulaire -->
                <button
                    type="submit"
                    name="form_modification_informations"
                    value="1">
                    Envoyer
                </button>
            </form>

        </fieldset>
        <hr>
        <h1>Modifier Votre adresse email</h1>
        <?php if ($modifier): ?>
            <h2 style="color:yellow">modification reussi </h2>
        <?php endif; ?>
        <?php if ($flash != null &&  $flash['name'] == 'email'): ?>
            <div class="alerte alerte-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <fieldset>
            <form action="" method="post">
                <label for="email">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="254"

                    value="<?= $user['email'] ?>">

                <button
                    type="submit"
                    name="form_modification_email"
                    value="1">
                    Envoyer
                </button>
            </form>
        </fieldset>
        <hr>
        <h1>Modifier le numero de téléphone</h1>
        <?php if ($modifier): ?>
            <h3 style="color:green">modification reussi </h3>
        <?php endif; ?>
        <?php if ($flash != null &&  $flash['name'] == 'telephone'): ?>
            <div class="alerte alerte-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        
        <fieldset>
            <form action="" method="post">
                <label for="telephone">Téléphone *</label>
                <input
                    type="text"
                    id="telephone"
                    name="telephone"
                    minlength="9"
                    maxlength="30"
                    require
                    value="<?= htmlspecialchars(formaterTelephone($_POST['telephone'] ?? ($user['telephone'] ?? '')), ENT_QUOTES, 'UTF-8') ?>">
                <button
                    type="submit"
                    name="form_modification_telephone"
                    value="1">
                    Envoyer
                </button>
            </form>
        </fieldset>
        <hr>
        <h1>Modifier le mot de passe</h1>
        <?php if (!empty($erreurMotDePasse)): ?>
            <div style="color: red;">
                <h4>Erreur</h4>
                <p><?= $erreurMotDePasse ?></p>
            </div>
        <?php endif ?>
        <?php if ($flash != null &&  $flash['name'] == 'mot de passe'): ?>
            <div class="alerte alerte-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        <fieldset>
            <form action="" method="post">
                <label for="mot_de_passe">Mot de passe *</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    minlength="6"
                    maxlength="50"
                    value="<?= $motDePasseActuel ?? "" ?>" /> <br>
                <label for="nouveau_mot_de_passe">Nouveau mot de passe *</label>
                <input
                    type="password"
                    id="nouveau_mot_de_passe"
                    name="nouveau_mot_de_passe"
                    minlength="6"
                    maxlength="50"
                    value="<?= $nouveauMotDePasse ?? "" ?>" /> <br>
                <label for="mot_de_passe_de_confirmation">Mot de passe de confirmation *</label>
                <input
                    type="password"
                    id="mot_de_passe_de_confirmation"
                    name="mot_de_passe_de_confirmation"
                    minlength="6"
                    maxlength="50"
                    value="<?= $confirmationMotPasse ?? "" ?>" />
                <button
                    type="submit"
                    name="form_modification_mot_de_passe"
                    value="1">
                    Envoyer
                </button>

            </form>
        </fieldset>
    <?php else : ?>

        <h1>Page Introuvable</h1>
    <?php endif; ?>
</body>

</html>