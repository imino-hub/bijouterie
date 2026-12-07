<?php
require __DIR__ . '/includes/init.php';
$title = 'Accueil';
$cats = $pdo->query('SELECT c.*, COUNT(p.id_produit) AS n FROM categorie c
    LEFT JOIN produit p ON p.id_categorie = c.id_categorie GROUP BY c.id_categorie ORDER BY c.libelle')->fetchAll();
$new = $pdo->query('SELECT p.*, c.libelle AS cat FROM produit p JOIN categorie c ON c.id_categorie = p.id_categorie
    ORDER BY p.date_ajout DESC, p.id_produit DESC LIMIT 4')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<div class="hero text-center mb-5">
 <h1>L'éclat de l'élégance</h1>
 <p class="lead">Bagues, colliers, bracelets et boucles d'oreilles en or et en argent.</p>
 <a class="btn btn-warning btn-lg" href="produits.php">Découvrir le catalogue</a>
</div>
<h3 class="mb-3">Nos catégories</h3>
<div class="row g-3 mb-5">
 <?php foreach ($cats as $c): ?>
  <div class="col-6 col-md-3"><a class="text-decoration-none" href="produits.php?cat=<?= $c['id_categorie'] ?>">
   <div class="card text-center h-100 shadow-sm"><div class="card-body">
    <h5><?= e($c['libelle']) ?></h5><small class="text-muted"><?= $c['n'] ?> article(s)</small>
   </div></div></a></div>
 <?php endforeach; ?>
</div>
<h3 class="mb-3">Nouveautés</h3>
<div class="row g-3"><?php foreach ($new as $p) echo product_card($p); ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
