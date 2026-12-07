<?php
require __DIR__ . '/../includes/init.php';
require_admin();
$title = 'Tableau de bord';
$nbCmd   = $pdo->query("SELECT COUNT(*) FROM commande")->fetchColumn();
$ca      = $pdo->query("SELECT COALESCE(SUM(montant_total),0) FROM commande WHERE statut <> 'annulee'")->fetchColumn();
$nbCli   = $pdo->query("SELECT COUNT(*) FROM client")->fetchColumn();
$attente = $pdo->query("SELECT COUNT(*) FROM commande WHERE statut = 'en_attente'")->fetchColumn();
$rupt    = $pdo->query("SELECT nom, stock FROM produit WHERE stock <= 3 ORDER BY stock")->fetchAll();
$parCat  = $pdo->query("SELECT * FROM v_ventes_par_categorie ORDER BY chiffre_affaires DESC")->fetchAll();
$top     = $pdo->query("SELECT * FROM v_ventes_par_produit ORDER BY quantite_vendue DESC LIMIT 5")->fetchAll();
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<div class="row g-3 mb-4">
 <?php foreach ([['Commandes', $nbCmd], ["Chiffre d'affaires", money($ca)], ['Clients', $nbCli], ['À traiter', $attente]] as [$l, $v]): ?>
  <div class="col-6 col-md-3"><div class="card shadow-sm text-center"><div class="card-body"><div class="text-muted"><?= $l ?></div><div class="fs-4 fw-bold"><?= $v ?></div></div></div></div>
 <?php endforeach; ?>
</div>
<div class="row g-4">
 <div class="col-md-4"><h5>Ventes par catégorie</h5><table class="table table-sm bg-white">
  <?php foreach ($parCat as $r): ?><tr><td><?= e($r['libelle']) ?></td><td class="text-end"><?= money($r['chiffre_affaires']) ?></td></tr><?php endforeach; ?>
  <?php if (!$parCat): ?><tr><td class="text-muted">Aucune vente</td></tr><?php endif; ?></table></div>
 <div class="col-md-4"><h5>Produits les plus vendus</h5><table class="table table-sm bg-white">
  <?php foreach ($top as $r): ?><tr><td><?= e($r['nom']) ?></td><td class="text-end"><?= $r['quantite_vendue'] ?></td></tr><?php endforeach; ?>
  <?php if (!$top): ?><tr><td class="text-muted">Aucune vente</td></tr><?php endif; ?></table></div>
 <div class="col-md-4"><h5>Stock faible (≤ 3)</h5><table class="table table-sm bg-white">
  <?php foreach ($rupt as $r): ?><tr><td><?= e($r['nom']) ?></td><td class="text-end"><span class="badge bg-<?= $r['stock'] ? 'warning text-dark' : 'danger' ?>"><?= $r['stock'] ?></span></td></tr><?php endforeach; ?>
  <?php if (!$rupt): ?><tr><td class="text-muted">Tout est en stock</td></tr><?php endif; ?></table></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
