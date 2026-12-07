<?php
require __DIR__ . '/../includes/init.php';
require_admin();
csrf_check();
$title = 'Produits et stocks';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($act === 'stock') {                                   // Op12
        $s = (int)($_POST['stock'] ?? -1);
        if ($s < 0) flash('Le stock doit être positif ou nul.', 'danger');
        else { $pdo->prepare('UPDATE produit SET stock = ? WHERE id_produit = ?')->execute([$s, $id]); flash('Stock mis à jour.'); }
    } elseif ($act === 'supprimer') {                         // Op10 (RG10)
        try { $pdo->prepare('DELETE FROM produit WHERE id_produit = ?')->execute([$id]); flash('Produit supprimé.'); }
        catch (PDOException $ex) { flash('Suppression impossible : ce produit figure dans des commandes. Mettez son stock à 0.', 'danger'); }
    }
    header('Location: ' . BASE . '/admin/produits.php'); exit;
}
$produits = $pdo->query('SELECT p.*, c.libelle AS cat FROM produit p JOIN categorie c ON c.id_categorie = p.id_categorie ORDER BY p.id_produit DESC')->fetchAll();
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<div class="d-flex justify-content-between mb-3"><h3>Produits et stocks</h3><a class="btn btn-dark" href="produit_form.php">+ Nouveau produit</a></div>
<div class="table-responsive"><table class="table bg-white align-middle">
 <thead><tr><th></th><th>Nom</th><th>Catégorie</th><th>Prix</th><th style="width:170px">Stock</th><th></th></tr></thead>
 <?php foreach ($produits as $p): ?>
 <tr><td style="width:60px"><?= product_img($p['image'], 'rounded') ?></td><td><?= e($p['nom']) ?></td><td><?= e($p['cat']) ?></td><td><?= money($p['prix']) ?></td>
  <td><form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="action" value="stock"><input type="hidden" name="id" value="<?= $p['id_produit'] ?>">
   <input class="form-control form-control-sm" type="number" min="0" name="stock" value="<?= $p['stock'] ?>"><button class="btn btn-sm btn-outline-dark">OK</button></form></td>
  <td class="text-nowrap"><a class="btn btn-sm btn-outline-dark" href="produit_form.php?id=<?= $p['id_produit'] ?>">Modifier</a>
   <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="action" value="supprimer"><input type="hidden" name="id" value="<?= $p['id_produit'] ?>">
   <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button></form></td></tr>
 <?php endforeach; ?>
</table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
