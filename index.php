<?php
require __DIR__ . '/includes/init.php';
$title = 'Accueil';
$cats = $pdo->query('SELECT c.*, COUNT(p.id_produit) AS n FROM categorie c
    LEFT JOIN produit p ON p.id_categorie = c.id_categorie GROUP BY c.id_categorie ORDER BY c.libelle')->fetchAll();
$new = $pdo->query('SELECT p.*, c.libelle AS cat FROM produit p JOIN categorie c ON c.id_categorie = p.id_categorie
    ORDER BY p.date_ajout DESC, p.id_produit DESC LIMIT 4')->fetchAll();
$vus = derniers_vus($pdo);   // cookie de préférences
$icones = ['Bagues' => '💍', 'Colliers' => '📿', 'Bracelets' => '🔗', "Boucles d'oreilles" => '✨'];
require __DIR__ . '/includes/header.php';
?>
<section class="hero<?= HERO_VIDEO ? ' has-video' : '' ?>">
 <?php if (HERO_VIDEO): ?>
  <video class="hero-video" autoplay muted loop playsinline preload="auto"><source src="<?= e(HERO_VIDEO) ?>" type="video/mp4"></video>
  <div class="hero-voile"></div>
 <?php endif; ?>
 <div class="hero-contenu">
  <h1>L'éclat de l'élégance</h1>
  <p class="lead">Bagues, colliers, bracelets et boucles d'oreilles en or et en argent, pour chaque moment précieux.</p>
  <a class="btn btn-dark btn-lg" href="produits.php">Découvrir le catalogue</a>
 </div>
</section>

<h3 class="section-title">Nos catégories</h3>
<div class="row g-3">
 <?php foreach ($cats as $c): ?>
  <div class="col-6 col-md-3 reveal"><a class="cat-card" href="produits.php?cat=<?= $c['id_categorie'] ?>">
   <div class="cat-icon"><?= $icones[$c['libelle']] ?? '💎' ?></div>
   <h5><?= e($c['libelle']) ?></h5><small class="text-muted"><?= $c['n'] ?> article(s)</small>
  </a></div>
 <?php endforeach; ?>
</div>

<h3 class="section-title">Nouveautés</h3>
<div class="row g-3"><?php foreach ($new as $p) echo product_card($p); ?></div>

<?php if ($vus): ?>
 <h3 class="section-title">Récemment consultés</h3>
 <div class="row g-3"><?php foreach ($vus as $p) echo product_card($p); ?></div>
<?php endif; ?>

<h3 class="section-title">Nos engagements</h3>
<div class="row g-3">
 <?php foreach ([
   ['gift', 'Écrin signature', 'Chaque pièce est présentée dans son écrin velours, prête à être offerte.'],
   ['gem', 'Pierres certifiées & or recyclé 18 carats', 'Diamants naturels traçables accompagnés de leur certificat.'],
   ['handshake', 'Accompagnement personnalisé en atelier', 'Ajustement de taille offert et gravure sur mesure.']] as [$ic, $t, $d]): ?>
  <div class="col-md-4 reveal"><div class="engagement-card">
   <span class="eng-icon"><?= icone($ic) ?></span><h5><?= e($t) ?></h5><p><?= e($d) ?></p>
  </div></div>
 <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
