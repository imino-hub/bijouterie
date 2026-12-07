<?php
require __DIR__ . '/../includes/init.php';
require_admin();
csrf_check();
$title = 'Commandes';
// Transitions autorisées (CVO)
$suite = ['en_attente' => ['confirmee', 'annulee'], 'confirmee' => ['expediee', 'annulee'], 'expediee' => ['livree'], 'livree' => [], 'annulee' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // Op8 et Op9
    $id = (int)$_POST['id']; $new = $_POST['statut'] ?? '';
    $st = $pdo->prepare('SELECT statut FROM commande WHERE id_commande = ?'); $st->execute([$id]); $cur = $st->fetchColumn();
    if ($cur && in_array($new, $suite[$cur], true)) {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE commande SET statut = ? WHERE id_commande = ?')->execute([$new, $id]);
        if ($new === 'annulee')   // Op9 : restituer le stock
            $pdo->prepare('UPDATE produit p JOIN ligne_commande l ON l.id_produit = p.id_produit SET p.stock = p.stock + l.quantite WHERE l.id_commande = ?')->execute([$id]);
        $pdo->commit();
        flash('Statut modifié.');
    } else flash('Changement de statut non autorisé.', 'danger');
    header('Location: ' . BASE . '/admin/commandes.php?id=' . $id); exit;
}
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $st = $pdo->prepare('SELECT c.*, u.nom, cl.prenom FROM commande c JOIN utilisateur u ON u.id_utilisateur = c.id_client
        JOIN client cl ON cl.id_utilisateur = c.id_client WHERE c.id_commande = ?');
    $st->execute([$id]); $cmd = $st->fetch();
    if (!$cmd) redirect('admin/commandes.php');
    $st = $pdo->prepare('SELECT l.*, p.nom FROM ligne_commande l JOIN produit p ON p.id_produit = l.id_produit WHERE l.id_commande = ?');
    $st->execute([$id]); $lignes = $st->fetchAll();
} else {
    $f = $_GET['statut'] ?? '';
    $sql = 'SELECT c.*, u.nom, cl.prenom FROM commande c JOIN utilisateur u ON u.id_utilisateur = c.id_client JOIN client cl ON cl.id_utilisateur = c.id_client';
    $st = $pdo->prepare($sql . (isset(statuts()[$f]) ? ' WHERE c.statut = ?' : '') . ' ORDER BY c.date_commande DESC');
    $st->execute(isset(statuts()[$f]) ? [$f] : []); $liste = $st->fetchAll();
}
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<?php if ($id): ?>
 <a href="commandes.php">← Toutes les commandes</a>
 <h3 class="my-3">Commande n°<?= $cmd['id_commande'] ?> <?= badge($cmd['statut']) ?></h3>
 <p>Client : <?= e($cmd['prenom'] . ' ' . $cmd['nom']) ?><br>Date : <?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?><br>Livraison : <?= e($cmd['adresse_livraison']) ?></p>
 <table class="table bg-white"><thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Sous-total</th></tr></thead>
 <?php foreach ($lignes as $l): ?><tr><td><?= e($l['nom']) ?></td><td><?= money($l['prix_unitaire']) ?></td><td><?= $l['quantite'] ?></td><td><?= money($l['prix_unitaire'] * $l['quantite']) ?></td></tr><?php endforeach; ?>
 <tfoot><tr><th colspan="3" class="text-end">Total</th><th><?= money($cmd['montant_total']) ?></th></tr></tfoot></table>
 <?php foreach ($suite[$cmd['statut']] as $s): ?>
  <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $cmd['id_commande'] ?>"><input type="hidden" name="statut" value="<?= $s ?>">
   <button class="btn btn-<?= $s === 'annulee' ? 'outline-danger' : 'dark' ?>" <?= $s === 'annulee' ? 'onclick="return confirm(\'Annuler et restituer le stock ?\')"' : '' ?>><?= $s === 'annulee' ? 'Annuler' : 'Passer à : ' . statuts()[$s][0] ?></button></form>
 <?php endforeach; ?>
<?php else: ?>
 <form class="mb-3 d-flex gap-2" method="get"><select class="form-select w-auto" name="statut"><option value="">Tous les statuts</option>
  <?php foreach (statuts() as $k => $s): ?><option value="<?= $k ?>" <?= ($f ?? '') === $k ? 'selected' : '' ?>><?= $s[0] ?></option><?php endforeach; ?></select><button class="btn btn-dark">Filtrer</button></form>
 <table class="table bg-white"><thead><tr><th>N°</th><th>Date</th><th>Client</th><th>Total</th><th>Statut</th><th></th></tr></thead>
 <?php foreach ($liste as $c): ?><tr><td><?= $c['id_commande'] ?></td><td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
  <td><?= e($c['prenom'] . ' ' . $c['nom']) ?></td><td><?= money($c['montant_total']) ?></td><td><?= badge($c['statut']) ?></td>
  <td><a class="btn btn-sm btn-outline-dark" href="?id=<?= $c['id_commande'] ?>">Gérer</a></td></tr><?php endforeach; ?></table>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
