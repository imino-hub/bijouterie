<?php
require __DIR__ . '/includes/init.php';
require_client();
$title = 'Mes commandes';
$id = (int)($_GET['id'] ?? 0);
if ($id) {   // RG8 : un client ne voit que ses propres commandes
    $st = $pdo->prepare('SELECT * FROM commande WHERE id_commande = ? AND id_client = ?');
    $st->execute([$id, $_SESSION['user_id']]); $cmd = $st->fetch();
    if (!$cmd) { flash('Commande introuvable.', 'warning'); redirect('mes_commandes.php'); }
    $st = $pdo->prepare('SELECT l.*, p.nom FROM ligne_commande l JOIN produit p ON p.id_produit = l.id_produit WHERE l.id_commande = ?');
    $st->execute([$id]); $lignes = $st->fetchAll();
} else {
    $st = $pdo->prepare('SELECT * FROM commande WHERE id_client = ? ORDER BY date_commande DESC');
    $st->execute([$_SESSION['user_id']]); $liste = $st->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>
<?php if ($id): ?>
 <a href="mes_commandes.php">← Mes commandes</a>
 <h2 class="my-3">Commande n°<?= $cmd['id_commande'] ?> <?= badge($cmd['statut']) ?></h2>
 <p>Passée le <?= date('d/m/Y à H:i', strtotime($cmd['date_commande'])) ?><br>Livraison : <?= e($cmd['adresse_livraison']) ?></p>
 <table class="table bg-white"><thead><tr><th>Produit</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th></tr></thead>
 <?php foreach ($lignes as $l): ?><tr><td><?= e($l['nom']) ?></td><td><?= money($l['prix_unitaire']) ?></td><td><?= $l['quantite'] ?></td><td><?= money($l['prix_unitaire'] * $l['quantite']) ?></td></tr><?php endforeach; ?>
 <tfoot><tr><th colspan="3" class="text-end">Total</th><th><?= money($cmd['montant_total']) ?></th></tr></tfoot></table>
<?php else: ?>
 <h2 class="mb-3">Mes commandes</h2>
 <?php if (!$liste): ?><div class="alert alert-info">Vous n'avez pas encore passé de commande.</div><?php else: ?>
 <table class="table bg-white"><thead><tr><th>N°</th><th>Date</th><th>Total</th><th>Statut</th><th></th></tr></thead>
 <?php foreach ($liste as $c): ?><tr><td><?= $c['id_commande'] ?></td><td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
  <td><?= money($c['montant_total']) ?></td><td><?= badge($c['statut']) ?></td>
  <td><a class="btn btn-sm btn-outline-dark" href="?id=<?= $c['id_commande'] ?>">Détail</a></td></tr><?php endforeach; ?></table>
 <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
