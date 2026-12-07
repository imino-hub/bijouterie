<?php
require __DIR__ . '/../includes/init.php';
require_admin();
csrf_check();
$title = 'Catégories';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // Op11
    $act = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $lib = trim($_POST['libelle'] ?? ''); $desc = trim($_POST['description'] ?? '');
    try {
        if ($act === 'supprimer') {
            $n = $pdo->prepare('SELECT COUNT(*) FROM produit WHERE id_categorie = ?'); $n->execute([$id]);
            if ($n->fetchColumn() > 0) flash('Suppression refusée : la catégorie contient des produits.', 'danger');
            else { $pdo->prepare('DELETE FROM categorie WHERE id_categorie = ?')->execute([$id]); flash('Catégorie supprimée.'); }
        } elseif ($lib === '' || mb_strlen($lib) > 50) {
            flash('Libellé requis (50 caractères max).', 'danger');
        } elseif ($act === 'ajouter') {
            $pdo->prepare('INSERT INTO categorie (libelle, description) VALUES (?, ?)')->execute([$lib, $desc ?: null]); flash('Catégorie ajoutée.');
        } elseif ($act === 'modifier') {
            $pdo->prepare('UPDATE categorie SET libelle = ?, description = ? WHERE id_categorie = ?')->execute([$lib, $desc ?: null, $id]); flash('Catégorie modifiée.');
        }
    } catch (PDOException $ex) { flash('Opération impossible (ce libellé existe peut-être déjà).', 'danger'); }
    header('Location: ' . BASE . '/admin/categories.php'); exit;
}
$cats = $pdo->query('SELECT c.*, COUNT(p.id_produit) AS n FROM categorie c LEFT JOIN produit p ON p.id_categorie = c.id_categorie GROUP BY c.id_categorie ORDER BY c.libelle')->fetchAll();
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<h3>Catégories</h3>
<table class="table bg-white align-middle">
 <thead><tr><th>Libellé</th><th>Description</th><th>Produits</th><th></th></tr></thead>
 <?php foreach ($cats as $c): $f = 'f' . $c['id_categorie']; ?>
 <tr>
  <td><form id="<?= $f ?>" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id_categorie'] ?>"></form>
   <input form="<?= $f ?>" class="form-control form-control-sm" name="libelle" value="<?= e($c['libelle']) ?>"></td>
  <td><input form="<?= $f ?>" class="form-control form-control-sm" name="description" value="<?= e($c['description']) ?>"></td>
  <td><?= $c['n'] ?></td>
  <td class="text-nowrap"><button form="<?= $f ?>" name="action" value="modifier" class="btn btn-sm btn-outline-dark">Enregistrer</button>
   <button form="<?= $f ?>" name="action" value="supprimer" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</button></td>
 </tr>
 <?php endforeach; ?>
 <tr class="table-light">
  <td><form id="fnew" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="ajouter"></form>
   <input form="fnew" class="form-control form-control-sm" name="libelle" placeholder="Nouvelle catégorie" required></td>
  <td><input form="fnew" class="form-control form-control-sm" name="description" placeholder="Description"></td><td></td>
  <td><button form="fnew" class="btn btn-sm btn-dark">Ajouter</button></td>
 </tr>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
