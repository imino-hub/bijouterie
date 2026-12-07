<?php
require 'config/database.php';

$requete = $pdo->query('SELECT id_produit, nom, prix, matiere FROM produit');
$produits = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits</title>
</head>
<body>
    <h1>Nos bijoux test</h1>
    <ul>
        <?php foreach ($produits as $p): ?>
            <li>
                <strong><?= htmlspecialchars($p['nom']) ?></strong>
                (<?= htmlspecialchars($p['matiere']) ?>) :
                <?= number_format($p['prix'], 2, ',', ' ') ?> MAD
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>