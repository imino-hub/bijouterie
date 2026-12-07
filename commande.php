<?php
require __DIR__ . '/includes/init.php';
require_client();
csrf_check();
if (empty($_SESSION['panier'])) { flash('Votre panier est vide.', 'warning'); redirect('panier.php'); }
$st = $pdo->prepare('SELECT adresse FROM client WHERE id_utilisateur = ?'); $st->execute([$_SESSION['user_id']]);
$adresse = trim($_POST['adresse'] ?? ($st->fetchColumn() ?: ''));
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($adresse === '' || mb_strlen($adresse) > 255) {
        $err = 'Indiquez une adresse de livraison (255 caractères max).';
    } else {
        try {
            $pdo->beginTransaction();
            $total = 0; $lignes = [];
            foreach ($_SESSION['panier'] as $id => $q) {          // Op5 : vérifier les stocks
                $s = $pdo->prepare('SELECT nom, prix, stock FROM produit WHERE id_produit = ? FOR UPDATE');
                $s->execute([$id]); $p = $s->fetch();
                if (!$p || $p['stock'] < $q) throw new RuntimeException('Stock insuffisant pour « ' . ($p['nom'] ?? 'un produit') . ' ».');
                $lignes[] = [$id, $q, $p['prix']]; $total += $q * $p['prix'];
            }
            $pdo->prepare("INSERT INTO commande (statut, montant_total, adresse_livraison, id_client) VALUES ('en_attente', ?, ?, ?)")
                ->execute([$total, $adresse, $_SESSION['user_id']]);   // Op6 : enregistrer la commande
            $idc = $pdo->lastInsertId();
            $li = $pdo->prepare('INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)');
            $up = $pdo->prepare('UPDATE produit SET stock = stock - ? WHERE id_produit = ?');
            foreach ($lignes as [$id, $q, $prix]) { $li->execute([$idc, $id, $q, $prix]); $up->execute([$q, $id]); }
            $pdo->commit();
            $_SESSION['panier'] = [];
            flash('Commande n°' . $idc . ' enregistrée. Merci !'); redirect('mes_commandes.php?id=' . $idc);
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $err = $ex instanceof RuntimeException ? $ex->getMessage() : 'Erreur lors de l\'enregistrement de la commande.';
        }
    }
}
[$items, $total] = cart_items($pdo);
$title = 'Valider la commande';
require __DIR__ . '/includes/header.php';
?>
<h2 class="mb-3">Valider ma commande</h2>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<table class="table bg-white">
 <?php foreach ($items as $p): ?><tr><td><?= e($p['nom']) ?> × <?= $p['qte'] ?></td><td class="text-end"><?= money($p['sous']) ?></td></tr><?php endforeach; ?>
 <tr class="fw-bold"><td>Total</td><td class="text-end"><?= money($total) ?></td></tr>
</table>
<form method="post" class="col-md-6"><?= csrf_field() ?>
 <label class="form-label">Adresse de livraison</label>
 <input class="form-control mb-3" name="adresse" value="<?= e($adresse) ?>" required>
 <button class="btn btn-warning">Confirmer la commande</button>
 <a class="btn btn-outline-secondary" href="panier.php">Retour au panier</a>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
