<?php
require __DIR__ . '/includes/init.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT p.*, c.libelle AS cat, b.taille_doigt, co.longueur_cm, br.tour_poignet_cm, bo.type_attache
    FROM produit p JOIN categorie c ON c.id_categorie = p.id_categorie
    LEFT JOIN bague b ON b.id_produit = p.id_produit
    LEFT JOIN collier co ON co.id_produit = p.id_produit
    LEFT JOIN bracelet br ON br.id_produit = p.id_produit
    LEFT JOIN boucle_oreille bo ON bo.id_produit = p.id_produit
    WHERE p.id_produit = ?');
$st->execute([$id]); $p = $st->fetch();
if (!$p) { http_response_code(404); $title = 'Introuvable'; require __DIR__ . '/includes/header.php';
    echo '<div class="alert alert-warning">Produit introuvable.</div>'; require __DIR__ . '/includes/footer.php'; exit; }
$title = $p['nom'];
memoriser_vu($p['id_produit']);   // cookie de préférences (si accepté)
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
 <div class="col-md-5"><div class="card zoom"><?= product_img($p['image'], 'detail') ?></div></div>
 <div class="col-md-7">
  <a href="produits.php?cat=<?= $p['id_categorie'] ?>" class="text-muted"><?= e($p['cat']) ?></a>
  <h2><?= e($p['nom']) ?></h2>
  <div class="detail-price"><?= money($p['prix']) ?></div>
  <p><?= nl2br(e($p['description'])) ?></p>
  <ul class="list-unstyled">
   <?php if ($p['matiere']): ?><li><strong>Matière :</strong> <?= e($p['matiere']) ?></li><?php endif; ?>
   <?php if ($p['taille_doigt'] !== null): ?><li><strong>Taille de doigt :</strong> <?= e($p['taille_doigt']) ?></li><?php endif; ?>
   <?php if ($p['longueur_cm'] !== null): ?><li><strong>Longueur :</strong> <?= e($p['longueur_cm']) ?> cm</li><?php endif; ?>
   <?php if ($p['tour_poignet_cm'] !== null): ?><li><strong>Tour de poignet :</strong> <?= e($p['tour_poignet_cm']) ?> cm</li><?php endif; ?>
   <?php if ($p['type_attache'] !== null): ?><li><strong>Attache :</strong> <?= e($p['type_attache']) ?></li><?php endif; ?>
  </ul>
  <?php if ($p['stock'] > 0): ?>
   <p class="text-success"><?= $p['stock'] <= 3 ? 'Plus que ' . $p['stock'] . ' en stock' : 'En stock' ?></p>
   <form method="post" action="panier.php" class="d-flex gap-2" style="max-width:380px">
    <?= csrf_field() ?><input type="hidden" name="action" value="ajouter"><input type="hidden" name="id" value="<?= $p['id_produit'] ?>">
    <div class="qty"><button type="button" data-step="-1">−</button><input type="number" name="qte" value="1" min="1" max="<?= $p['stock'] ?>"><button type="button" data-step="1">+</button></div>
    <button class="btn btn-dark text-nowrap">Ajouter au panier</button>
   </form>
  <?php else: ?><span class="badge bg-secondary fs-6">Rupture de stock</span><?php endif; ?>
 </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
