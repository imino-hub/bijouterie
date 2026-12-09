<?php
require __DIR__ . '/../includes/init.php';
require_admin();
csrf_check();
$id = (int)($_GET['id'] ?? 0);
$title = $id ? 'Modifier un produit' : 'Nouveau produit';
// Spécialisations (contrainte X) : type => [table, colonne, libellé]
$types = ['bague' => ['bague', 'taille_doigt', 'Taille de doigt (entier)'],
          'collier' => ['collier', 'longueur_cm', 'Longueur en cm'],
          'bracelet' => ['bracelet', 'tour_poignet_cm', 'Tour de poignet en cm'],
          'boucle' => ['boucle_oreille', 'type_attache', "Type d'attache"]];
$p = ['nom' => '', 'description' => '', 'prix' => '', 'stock' => 0, 'matiere' => '', 'id_categorie' => 0, 'image' => null];
$type = ''; $specif = '';
if ($id) {
    $st = $pdo->prepare('SELECT * FROM produit WHERE id_produit = ?'); $st->execute([$id]); $p = $st->fetch();
    if (!$p) redirect('admin/produits.php');
    foreach ($types as $k => [$t, $col]) {
        $s = $pdo->prepare("SELECT $col FROM $t WHERE id_produit = ?"); $s->execute([$id]);
        if (($v = $s->fetchColumn()) !== false) { $type = $k; $specif = $v; }
    }
}
$cats = $pdo->query('SELECT * FROM categorie ORDER BY libelle')->fetchAll();
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p['nom'] = trim($_POST['nom'] ?? ''); $p['description'] = trim($_POST['description'] ?? '');
    $p['prix'] = str_replace(',', '.', trim($_POST['prix'] ?? '')); $p['stock'] = $_POST['stock'] ?? '';
    $p['matiere'] = trim($_POST['matiere'] ?? ''); $p['id_categorie'] = (int)($_POST['id_categorie'] ?? 0);
    $type = $_POST['type'] ?? ''; $specif = trim($_POST['specif'] ?? '');
    if ($p['nom'] === '' || mb_strlen($p['nom']) > 100) $err[] = 'Nom requis (100 caractères max).';
    if (mb_strlen($p['description']) > 500) $err[] = 'Description : 500 caractères max.';
    if (!is_numeric($p['prix']) || $p['prix'] <= 0) $err[] = 'Le prix doit être supérieur à 0.';
    if (!ctype_digit((string)$p['stock'])) $err[] = 'Le stock doit être un entier positif ou nul.';
    if (!in_array($p['id_categorie'], array_column($cats, 'id_categorie'))) $err[] = 'Choisissez une catégorie.';
    if ($type !== '' && !isset($types[$type])) $err[] = 'Type invalide.';
    if ($type !== '' && $specif === '') $err[] = 'Renseignez la caractéristique du type choisi.';
    if (in_array($type, ['bague', 'collier', 'bracelet'], true) && $specif !== '' && !is_numeric(str_replace(',', '.', $specif))) $err[] = 'La caractéristique doit être un nombre.';
    $image = trim($_POST['image_url'] ?? '');                 // image par URL (pas de téléversement)
    if ($image !== '' && (!preg_match('#^https?://#i', $image) || !filter_var($image, FILTER_VALIDATE_URL) || mb_strlen($image) > 500))
        $err[] = "L'URL de l'image doit commencer par http:// ou https:// (500 caractères max).";
    $image = $image !== '' ? $image : null;
    $p['image'] = $image;
    if (!$err) {
        try {
            $pdo->beginTransaction();
            $data = [$p['nom'], $p['description'] ?: null, $p['prix'], (int)$p['stock'], $image, $p['matiere'] ?: null, $p['id_categorie']];
            if ($id) { $pdo->prepare('UPDATE produit SET nom=?, description=?, prix=?, stock=?, image=?, matiere=?, id_categorie=? WHERE id_produit=?')->execute([...$data, $id]); }
            else { $pdo->prepare('INSERT INTO produit (nom, description, prix, stock, image, matiere, id_categorie) VALUES (?,?,?,?,?,?,?)')->execute($data); $id = $pdo->lastInsertId(); }
            foreach ($types as [$t]) $pdo->prepare("DELETE FROM $t WHERE id_produit = ?")->execute([$id]);   // X : un seul sous-type
            if ($type !== '') { [$t, $col] = $types[$type]; $val = $type === 'boucle' ? $specif : str_replace(',', '.', $specif);
                $pdo->prepare("INSERT INTO $t (id_produit, $col) VALUES (?, ?)")->execute([$id, $val]); }
            $pdo->commit();
            flash('Produit enregistré.'); redirect('admin/produits.php');
        } catch (PDOException $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); $err[] = "Erreur d'enregistrement."; }
    }
}
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/admin_nav.php';
?>
<h3><?= e($title) ?></h3>
<?php foreach ($err as $m): ?><div class="alert alert-danger py-2"><?= e($m) ?></div><?php endforeach; ?>
<form method="post" class="row g-3 col-lg-8"><?= csrf_field() ?>
 <div class="col-md-8"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?= e($p['nom']) ?>" required></div>
 <div class="col-md-4"><label class="form-label">Catégorie</label><select class="form-select" name="id_categorie" required><option value="">Choisir…</option>
  <?php foreach ($cats as $c): ?><option value="<?= $c['id_categorie'] ?>" <?= $p['id_categorie'] == $c['id_categorie'] ? 'selected' : '' ?>><?= e($c['libelle']) ?></option><?php endforeach; ?></select></div>
 <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($p['description']) ?></textarea></div>
 <div class="col-md-4"><label class="form-label">Prix (MAD)</label><input class="form-control" name="prix" value="<?= e($p['prix']) ?>" required></div>
 <div class="col-md-4"><label class="form-label">Stock</label><input class="form-control" type="number" min="0" name="stock" value="<?= e($p['stock']) ?>" required></div>
 <div class="col-md-4"><label class="form-label">Matière</label><input class="form-control" name="matiere" value="<?= e($p['matiere']) ?>" placeholder="Or 18k, Argent 925…"></div>
 <div class="col-md-5"><label class="form-label">Type de bijou</label><select class="form-select" name="type" id="type">
  <option value="">Aucun type particulier</option>
  <?php foreach ($types as $k => $t): ?><option value="<?= $k ?>" data-l="<?= e($t[2]) ?>" <?= $type === $k ? 'selected' : '' ?>><?= ucfirst($k === 'boucle' ? "Boucle d'oreille" : $k) ?></option><?php endforeach; ?></select></div>
 <div class="col-md-7" id="blocSpecif"><label class="form-label" id="lblSpecif">Caractéristique</label><input class="form-control" name="specif" value="<?= e($specif) ?>"></div>
 <div class="col-12"><label class="form-label">URL de l'image</label>
  <input class="form-control" type="url" name="image_url" id="imageUrl" value="<?= e($p['image']) ?>" placeholder="https://exemple.com/photo.jpg">
  <div class="form-text">Collez le lien direct d'une photo (.jpg, .png, .webp) : rien à télécharger.</div>
  <img id="imagePreview" class="rounded mt-2" style="max-height:130px;display:none" alt="Aperçu"></div>
 <div class="col-12"><button class="btn btn-dark">Enregistrer</button> <a class="btn btn-outline-secondary" href="produits.php">Annuler</a></div>
</form>
<script>
const t = document.getElementById('type'), b = document.getElementById('blocSpecif'), l = document.getElementById('lblSpecif');
function maj() { const o = t.options[t.selectedIndex]; b.style.display = t.value ? '' : 'none'; l.textContent = o.dataset.l || ''; }
t.addEventListener('change', maj); maj();
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
