<?php
require 'config/database.php';

$requete = $pdo->query('SELECT id_categorie, libelle, description FROM categorie');
$categories = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catégories</title>
</head>
<body>
    <h1>Nos catégories</h1>
    <ul>
        <?php foreach ($categories as $cat): ?>
            <li>
                <strong><?= htmlspecialchars($cat['libelle']) ?></strong> :
                <?= htmlspecialchars($cat['description']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>