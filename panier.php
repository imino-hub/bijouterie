<?php
require __DIR__ . '/includes/init.php';
csrf_check();
$_SESSION['panier'] = $_SESSION['panier'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    $id  = (int)($_POST['id'] ?? 0);
    $qte = max(0, (int)($_POST['qte'] ?? 1));
    if ($act === 'vider') {
        $_SESSION['panier'] = [];
    } elseif (in_array($act, ['ajouter', 'maj', 'supprimer'], true)) {
        $st = $pdo->prepare('SELECT stock FROM produit WHERE id_produit = ?'); $st->execute([$id]); $p = $st->fetch();
        if (!$p) {
            flash('Produit introuvable.', 'danger');
        } elseif ($act === 'supprimer' || ($act === 'maj' && $qte === 0)) {
            unset($_SESSION['panier'][$id]);
        } else {
            $n = $act === 'ajouter' ? ($_SESSION['panier'][$id] ?? 0) + max(1, $qte) : $qte;
            if ($n > $p['stock']) { $n = (int)$p['stock']; flash('Quantité limitée au stock disponible (' . $n . ').', 'warning'); }
            elseif ($act === 'ajouter') flash('Article ajouté au panier.');
            if ($n > 0) $_SESSION['panier'][$id] = $n; else unset($_SESSION['panier'][$id]);
        }
    }
    redirect('panier.php');
}
[$items, $total] = cart_items($pdo);
$title = 'Panier';
require __DIR__ . '/includes/header.php';
?>
<h2 class="section-title" style="margin-top:0">Mon panier</h2>
<?php if (!$items): ?>
 <div class="alert alert-info">Votre panier est vide. <a href="produits.php">Voir le catalogue</a></div>
<?php else: ?>
<div class="table-responsive"><table class="table align-middle bg-white">
 <thead><tr><th>Produit</th><th>Prix</th><th style="width:140px">Quantité</th><th>Sous-total</th><th></th></tr></thead>
 <?php foreach ($items as $p): ?>
 <tr data-prix="<?= $p['prix'] ?>">
  <td><a href="produit.php?id=<?= $p['id_produit'] ?>"><?= e($p['nom']) ?></a></td>
  <td><?= money($p['prix']) ?></td>
  <td style="min-width:200px"><form method="post" class="d-flex gap-1 align-items-center"><?= csrf_field() ?>
   <input type="hidden" name="action" value="maj"><input type="hidden" name="id" value="<?= $p['id_produit'] ?>">
   <div class="qty"><button type="button" data-step="-1">−</button><input type="number" name="qte" value="<?= $p['qte'] ?>" min="0" max="<?= $p['stock'] ?>"><button type="button" data-step="1">+</button></div>
   <button class="btn btn-sm btn-outline-dark">OK</button></form></td>
  <td class="sous"><?= money($p['sous']) ?></td>
  <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="supprimer">
   <input type="hidden" name="id" value="<?= $p['id_produit'] ?>"><button class="btn btn-sm btn-outline-danger">Retirer</button></form></td>
 </tr>
 <?php endforeach; ?>
 <tfoot><tr><th colspan="3" class="text-end">Total</th><th colspan="2" id="total" class="cart-total"><?= money($total) ?></th></tr></tfoot>
</table></div>
<div class="d-flex gap-2">
 <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="vider"><button class="btn btn-outline-secondary">Vider le panier</button></form>
 <a class="btn btn-warning" href="commande.php">Valider la commande</a>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
