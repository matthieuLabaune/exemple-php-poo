<?php
/**
 * Exemple de Login avec Session
 *
 * Montre comment utiliser les sessions pour l'authentification
 * (sans base de données, utilisateurs en dur pour l'exemple)
 */

session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Utilisateurs en dur (en vrai, ça vient de la DB !)
    $users = [
        'jean@email.com' => [
            'id' => 1,
            'name' => 'Jean Dupont',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'user'
        ],
        'admin@email.com' => [
            'id' => 2,
            'name' => 'Admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin'
        ]
    ];

    // Vérification
    if (isset($users[$email]) && password_verify($password, $users[$email]['password'])) {
        // Connexion réussie → stocker en session
        $_SESSION['user'] = [
            'id' => $users[$email]['id'],
            'email' => $email,
            'name' => $users[$email]['name'],
            'role' => $users[$email]['role']
        ];
        $_SESSION['login_time'] = time();

        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Email ou mot de passe incorrect';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 50px auto; }
        .error { color: red; padding: 10px; background: #fee; margin-bottom: 20px; }
        form div { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; cursor: pointer; }
        .info { background: #e7f3ff; padding: 15px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Connexion</h1>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Se connecter</button>
    </form>

    <div class="info">
        <strong>Comptes de test :</strong><br>
        - jean@email.com / password123<br>
        - admin@email.com / admin123
    </div>
</body>
</html>
