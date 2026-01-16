<?php
/**
 * Exemple GET - Données dans l'URL
 *
 * Tester avec : get-example.php?id=5&name=Jean&page=2
 */

// Récupérer les paramètres GET
$id = $_GET['id'] ?? null;
$name = $_GET['name'] ?? 'Anonyme';
$page = $_GET['page'] ?? 1;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exemple GET</title>
</head>
<body>
    <h1>Exemple de requête GET</h1>

    <h2>Paramètres reçus :</h2>
    <ul>
        <li><strong>id :</strong> <?= htmlspecialchars($id ?? 'non défini') ?></li>
        <li><strong>name :</strong> <?= htmlspecialchars($name) ?></li>
        <li><strong>page :</strong> <?= htmlspecialchars($page) ?></li>
    </ul>

    <h2>Contenu de $_GET :</h2>
    <pre><?php print_r($_GET); ?></pre>

    <h2>Tester avec des liens :</h2>
    <ul>
        <li><a href="?id=1&name=Alice">?id=1&name=Alice</a></li>
        <li><a href="?id=2&name=Bob&page=3">?id=2&name=Bob&page=3</a></li>
        <li><a href="?search=tshirt&category=vetements">?search=tshirt&category=vetements</a></li>
    </ul>

    <h2>Cas d'usage GET :</h2>
    <ul>
        <li>Pagination : ?page=2</li>
        <li>Filtres : ?category=electronics&price_max=100</li>
        <li>Recherche : ?q=mot-clé</li>
        <li>Tri : ?sort=price&order=asc</li>
    </ul>
</body>
</html>
