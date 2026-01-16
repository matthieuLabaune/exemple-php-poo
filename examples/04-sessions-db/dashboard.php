<?php
/**
 * Dashboard - Page protégée par session
 */

session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login-form.php');
    exit;
}

$user = $_SESSION['user'];
$loginTime = $_SESSION['login_time'] ?? time();
$duration = time() - $loginTime;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 50px auto; }
        .welcome { background: #e7f3ff; padding: 20px; margin-bottom: 20px; }
        .session-info { background: #f5f5f5; padding: 15px; }
        .logout { margin-top: 20px; }
        .admin { background: #fff3cd; padding: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Dashboard</h1>

    <div class="welcome">
        <h2>Bienvenue, <?= htmlspecialchars($user['name']) ?> !</h2>
        <p>Vous êtes connecté en tant que : <strong><?= htmlspecialchars($user['role']) ?></strong></p>
    </div>

    <?php if ($user['role'] === 'admin'): ?>
        <div class="admin">
            <strong>Zone Admin</strong><br>
            Vous avez accès aux fonctionnalités d'administration.
        </div>
    <?php endif; ?>

    <div class="session-info">
        <h3>Informations de session :</h3>
        <ul>
            <li><strong>User ID :</strong> <?= $user['id'] ?></li>
            <li><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></li>
            <li><strong>Session ID :</strong> <?= session_id() ?></li>
            <li><strong>Connecté depuis :</strong> <?= floor($duration / 60) ?> min <?= $duration % 60 ?> sec</li>
        </ul>

        <h4>Contenu de $_SESSION['user'] :</h4>
        <pre><?php print_r($user); ?></pre>
    </div>

    <div class="logout">
        <a href="logout.php">Se déconnecter</a>
    </div>

    <hr>
    <h3>Comment ça marche ?</h3>
    <ol>
        <li>À la connexion, on stocke les infos user dans <code>$_SESSION['user']</code></li>
        <li>Sur chaque page protégée, on vérifie si <code>$_SESSION['user']</code> existe</li>
        <li>Si non connecté → redirection vers login</li>
        <li>À la déconnexion → on détruit la session</li>
    </ol>
</body>
</html>
