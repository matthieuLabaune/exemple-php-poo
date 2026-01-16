<?php
/**
 * Traitement des données POST
 */

// Vérifier que c'est bien une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: post-form.php');
    exit;
}

// Récupérer les données POST
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$message = $_POST['message'] ?? '';
$formToken = $_POST['form_token'] ?? '';

// Validation basique
$errors = [];

if (empty($email)) {
    $errors[] = "L'email est requis";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'email n'est pas valide";
}

if (empty($password)) {
    $errors[] = "Le mot de passe est requis";
} elseif (strlen($password) < 6) {
    $errors[] = "Le mot de passe doit faire au moins 6 caractères";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat POST</title>
</head>
<body>
    <h1>Données POST reçues</h1>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <h2>Erreurs :</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php else: ?>
        <div style="color: green;">
            <h2>Succès !</h2>
        </div>
    <?php endif; ?>

    <h2>Données reçues :</h2>
    <ul>
        <li><strong>Email :</strong> <?= htmlspecialchars($email) ?></li>
        <li><strong>Password :</strong> [masqué - <?= strlen($password) ?> caractères]</li>
        <li><strong>Message :</strong> <?= htmlspecialchars($message) ?></li>
        <li><strong>Token :</strong> <?= htmlspecialchars($formToken) ?></li>
    </ul>

    <h2>Contenu brut de $_POST :</h2>
    <pre><?php
        $postSafe = $_POST;
        $postSafe['password'] = '[MASQUÉ]';
        print_r($postSafe);
    ?></pre>

    <p><a href="post-form.php">← Retour au formulaire</a></p>
</body>
</html>
