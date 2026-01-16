<?php
/**
 * Destruction de session
 */

session_start();

// Vider toutes les variables de session
$_SESSION = [];

// Supprimer le cookie de session
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Détruire la session
session_destroy();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Session détruite</title>
</head>
<body>
    <h1>Session détruite !</h1>
    <p>Toutes les données de session ont été supprimées.</p>
    <p><a href="session-basics.php">Retour aux bases</a> (nouvelle session créée)</p>
</body>
</html>
