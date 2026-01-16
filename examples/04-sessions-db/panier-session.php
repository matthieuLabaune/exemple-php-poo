<?php
/**
 * Panier en Session
 *
 * Exemple de panier stocké en session (temporaire)
 * vs commande en base de données (permanent)
 */

session_start();

// Initialiser le panier s'il n'existe pas
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Produits disponibles (en vrai, ça vient de la DB)
$products = [
    1 => ['id' => 1, 'name' => 'T-shirt', 'price' => 29.99],
    2 => ['id' => 2, 'name' => 'Jean', 'price' => 79.99],
    3 => ['id' => 3, 'name' => 'Sneakers', 'price' => 99.99],
    4 => ['id' => 4, 'name' => 'Casquette', 'price' => 19.99],
];

// Traitement des actions
$action = $_GET['action'] ?? '';
$productId = (int)($_GET['id'] ?? 0);

switch ($action) {
    case 'add':
        if (isset($products[$productId])) {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]['quantity']++;
            } else {
                $_SESSION['cart'][$productId] = [
                    'product' => $products[$productId],
                    'quantity' => 1
                ];
            }
        }
        header('Location: panier-session.php');
        exit;

    case 'remove':
        unset($_SESSION['cart'][$productId]);
        header('Location: panier-session.php');
        exit;

    case 'clear':
        $_SESSION['cart'] = [];
        header('Location: panier-session.php');
        exit;

    case 'checkout':
        // Ici on sauvegarderait en DB (commande permanente)
        // Pour l'exemple, on simule juste
        $orderId = rand(1000, 9999);
        $_SESSION['last_order'] = [
            'id' => $orderId,
            'items' => $_SESSION['cart'],
            'total' => array_sum(array_map(fn($item) => $item['product']['price'] * $item['quantity'], $_SESSION['cart']))
        ];
        $_SESSION['cart'] = [];  // Vider le panier après commande
        header('Location: panier-session.php?action=confirmed');
        exit;
}

// Calcul du total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['product']['price'] * $item['quantity'];
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier en Session</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 20px auto; }
        .products, .cart { margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f5f5f5; }
        .total { font-weight: bold; font-size: 1.2em; }
        .success { background: #d4edda; padding: 15px; margin-bottom: 20px; }
        .info { background: #e7f3ff; padding: 15px; margin-top: 20px; }
        .actions a { margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Panier en Session</h1>

    <?php if ($action === 'confirmed' && isset($_SESSION['last_order'])): ?>
        <div class="success">
            <strong>Commande #<?= $_SESSION['last_order']['id'] ?> confirmée !</strong><br>
            Total : <?= number_format($_SESSION['last_order']['total'], 2) ?> €<br>
            <small>Cette commande serait sauvegardée en base de données (permanent).</small>
        </div>
    <?php endif; ?>

    <div class="products">
        <h2>Produits disponibles</h2>
        <table>
            <tr>
                <th>Produit</th>
                <th>Prix</th>
                <th>Action</th>
            </tr>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= number_format($product['price'], 2) ?> €</td>
                    <td><a href="?action=add&id=<?= $product['id'] ?>">Ajouter au panier</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="cart">
        <h2>Mon Panier (en SESSION)</h2>
        <?php if (empty($_SESSION['cart'])): ?>
            <p>Le panier est vide.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product']['name']) ?></td>
                        <td><?= number_format($item['product']['price'], 2) ?> €</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['product']['price'] * $item['quantity'], 2) ?> €</td>
                        <td><a href="?action=remove&id=<?= $item['product']['id'] ?>">Retirer</a></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="total">TOTAL</td>
                    <td class="total"><?= number_format($total, 2) ?> €</td>
                    <td></td>
                </tr>
            </table>

            <div class="actions">
                <a href="?action=clear">Vider le panier</a>
                <a href="?action=checkout"><strong>Commander</strong></a>
            </div>
        <?php endif; ?>
    </div>

    <div class="info">
        <h3>Session vs Database</h3>
        <table>
            <tr>
                <th></th>
                <th>SESSION (temporaire)</th>
                <th>DATABASE (permanent)</th>
            </tr>
            <tr>
                <td><strong>Panier</strong></td>
                <td>✅ Stocké en session<br><small>Perdu si fermeture navigateur</small></td>
                <td>❌ Non sauvegardé</td>
            </tr>
            <tr>
                <td><strong>Commande</strong></td>
                <td>❌ Vidé après commande</td>
                <td>✅ Sauvegardée en DB<br><small>Historique permanent</small></td>
            </tr>
        </table>
    </div>

    <h3>Contenu de $_SESSION['cart'] :</h3>
    <pre><?php print_r($_SESSION['cart']); ?></pre>
</body>
</html>
