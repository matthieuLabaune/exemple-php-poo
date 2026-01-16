<?php
/**
 * Sessions PHP - Les bases
 *
 * La session permet de stocker des données côté SERVEUR
 * qui persistent entre les pages pour UN utilisateur
 */

// TOUJOURS démarrer la session en premier !
session_start();

// ============================================
// ÉCRIRE DANS LA SESSION
// ============================================

// Stocker des valeurs simples
$_SESSION['username'] = 'Jean';
$_SESSION['user_id'] = 42;
$_SESSION['role'] = 'user';

// Stocker un tableau
$_SESSION['preferences'] = [
    'theme' => 'dark',
    'language' => 'fr'
];

// Compteur de visites (persiste entre les rechargements)
if (!isset($_SESSION['visits'])) {
    $_SESSION['visits'] = 0;
}
$_SESSION['visits']++;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sessions PHP - Bases</title>
</head>
<body>
    <h1>Sessions PHP - Les bases</h1>

    <h2>Données en session :</h2>
    <ul>
        <li><strong>Username :</strong> <?= htmlspecialchars($_SESSION['username']) ?></li>
        <li><strong>User ID :</strong> <?= $_SESSION['user_id'] ?></li>
        <li><strong>Role :</strong> <?= htmlspecialchars($_SESSION['role']) ?></li>
        <li><strong>Visites :</strong> <?= $_SESSION['visits'] ?></li>
    </ul>

    <h2>ID de session :</h2>
    <p><code><?= session_id() ?></code></p>
    <p><small>Cet ID est stocké dans un cookie PHPSESSID</small></p>

    <h2>Contenu complet de $_SESSION :</h2>
    <pre><?php print_r($_SESSION); ?></pre>

    <h2>Actions :</h2>
    <ul>
        <li><a href="<?= $_SERVER['PHP_SELF'] ?>">Recharger la page</a> (le compteur augmente)</li>
        <li><a href="session-destroy.php">Détruire la session</a></li>
    </ul>

    <h2>Code PHP :</h2>
    <pre>
// Démarrer la session
session_start();

// Écrire
$_SESSION['username'] = 'Jean';
$_SESSION['user_id'] = 42;

// Lire
echo $_SESSION['username'];

// Vérifier si existe
if (isset($_SESSION['user_id'])) {
    // ...
}

// Supprimer une clé
unset($_SESSION['role']);

// Détruire toute la session
session_destroy();
    </pre>
</body>
</html>
