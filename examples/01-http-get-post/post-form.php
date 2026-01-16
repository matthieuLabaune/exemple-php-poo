<?php
/**
 * Formulaire POST - Les données sont envoyées dans le corps de la requête
 * (non visibles dans l'URL)
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire POST</title>
    <style>
        form { max-width: 400px; margin: 20px 0; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Formulaire POST</h1>

    <p>Les données POST sont envoyées dans le corps de la requête HTTP,
    elles ne sont pas visibles dans l'URL.</p>

    <form action="post-handler.php" method="POST">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <label for="message">Message :</label>
        <textarea id="message" name="message" rows="4"></textarea>

        <input type="hidden" name="form_token" value="abc123">

        <button type="submit">Envoyer (POST)</button>
    </form>

    <h2>Cas d'usage POST :</h2>
    <ul>
        <li>Formulaires de connexion (login)</li>
        <li>Inscription utilisateur</li>
        <li>Envoi de données sensibles</li>
        <li>Upload de fichiers</li>
        <li>Création/modification de données</li>
    </ul>
</body>
</html>
