<?php
require __DIR__ . '/includes/init.php';
$title = 'Catalogue';
$cat = (int)($_GET['cat'] ?? 0);
$q   = trim($_GET['q'] ?? '');
$mat = trim($_GET['matiere'] ?? '');
$max = (float)($_GET['max'] ?? 0);
$tri = $_GET['tri'] ?? 'recent';
$orders = ['recent' => 'p.date_ajout DESC, p.id_produit DESC', 'asc' => 'p.prix ASC', 'desc' => 'p.prix DESC'];
if (!isset($orders[$tri])) $tri = 'recent';

$sql = 'SELECT p.*, c.libelle AS cat FROM produit p JOIN categorie c ON c.id_categorie = p.id_categorie WHERE 1=1';
$params = [];
if ($cat)       { $sql .= ' AND p.id_categorie = ?'; $params[] = $cat; }
if ($q !== '')  { $sql .= ' AND (p.nom LIKE ? OR p.description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($mat !== ''){ $sql .= ' AND p.matiere = ?'; $params[] = $mat; }
if ($max > 0)   { $sql .= ' AND p.prix <= ?'; $params[] = $max; }
$sql .= ' ORDER BY ' . $orders[$tri];
$st = $pdo->prepare($sql); $st->execute($params); $produits = $st->fetchAll();

$cats = $pdo->query('SELECT * FROM categorie ORDER BY libelle')->fetchAll();
$mats = $pdo->query('SELECT DISTINCT matiere FROM produit WHERE matiere IS NOT NULL ORDER BY matiere')->fetchAll(PDO::FETCH_COLUMN);
require __DIR__ . '/includes/header.php';
?>
<h2 class="section-title" style="margin-top:0">Notre catalogue</h2>
<form class="row g-2 mb-4 filters mx-0" method="get">
 <div class="col-md-3"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher un bijou"></div>
 <div class="col-md-2"><select class="form-select" name="cat"><option value="0">Toutes catégories</option>
  <?php foreach ($cats as $c): ?><option value="<?= $c['id_categorie'] ?>" <?= $cat == $c['id_categorie'] ? 'selected' : '' ?>><?= e($c['libelle']) ?></option><?php endforeach; ?>
 </select></div>
 <div class="col-md-2"><select class="form-select" name="matiere"><option value="">Toutes matières</option>
  <?php foreach ($mats as $m): ?><option <?= $mat === $m ? 'selected' : '' ?>><?= e($m) ?></option><?php endforeach; ?>
 </select></div>
 <div class="col-md-2"><input class="form-control" type="number" min="0" name="max" value="<?= $max ?: '' ?>" placeholder="Prix max (MAD)"></div>
 <div class="col-md-2"><select class="form-select" name="tri">
  <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>Plus récents</option>
  <option value="asc" <?= $tri === 'asc' ? 'selected' : '' ?>>Prix croissant</option>
  <option value="desc" <?= $tri === 'desc' ? 'selected' : '' ?>>Prix décroissant</option></select></div>
 <div class="col-md-1"><button class="btn btn-dark w-100">OK</button></div>
</form>
<?php if (!$produits): ?><div class="alert alert-info">Aucun bijou ne correspond à votre recherche.</div><?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
 <input id="filtreLive" class="form-control" style="max-width:280px" placeholder="Filtrer instantanément…" aria-label="Filtrer les résultats">
 <span id="compteur" class="text-muted"></span>
</div>
<div id="aucun" class="alert alert-info" hidden>Aucun bijou ne porte ce nom.</div>
<div class="row g-3"><?php foreach ($produits as $p) echo product_card($p); ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
