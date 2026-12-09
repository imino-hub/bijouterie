<?php
require __DIR__ . '/includes/init.php';
csrf_check();
$title = 'Inscription'; $err = []; $v = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'adresse' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';
    if ($v['nom'] === '' || mb_strlen($v['nom']) > 50) $err[] = 'Nom requis (50 caractères max).';
    if ($v['prenom'] === '' || mb_strlen($v['prenom']) > 50) $err[] = 'Prénom requis (50 caractères max).';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['email']) > 100) $err[] = 'Adresse e-mail invalide.';
    if (strlen($mdp) < 8) $err[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($mdp !== ($_POST['confirmation'] ?? '')) $err[] = 'Les mots de passe ne correspondent pas.';
    if (!$err) {
        $st = $pdo->prepare('SELECT 1 FROM utilisateur WHERE email = ?'); $st->execute([$v['email']]);
        if ($st->fetch()) $err[] = 'Cette adresse e-mail est déjà utilisée.';
    }
    if (!$err) {
        try {
            $pdo->beginTransaction();   // XT : utilisateur + client créés ensemble
            $pdo->prepare('INSERT INTO utilisateur (nom, email, mot_de_passe) VALUES (?, ?, ?)')
                ->execute([$v['nom'], $v['email'], password_hash($mdp, PASSWORD_DEFAULT)]);
            $pdo->prepare('INSERT INTO client (id_utilisateur, prenom, telephone, adresse) VALUES (?, ?, ?, ?)')
                ->execute([$pdo->lastInsertId(), $v['prenom'], $v['telephone'] ?: null, $v['adresse'] ?: null]);
            $pdo->commit();
            flash('Compte créé, vous pouvez vous connecter.'); redirect('connexion.php');
        } catch (PDOException $ex) { $pdo->rollBack(); $err[] = 'Erreur lors de la création du compte.'; }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6">
<h2 class="mb-3">Créer un compte</h2>
<?php foreach ($err as $m): ?><div class="alert alert-danger py-2"><?= e($m) ?></div><?php endforeach; ?>
<form method="post" class="row g-3" data-validate novalidate><?= csrf_field() ?>
 <div class="col-6"><label class="form-label">Nom</label><input class="form-control" name="nom" value="<?= e($v['nom']) ?>" required><div class="invalid-feedback"></div></div>
 <div class="col-6"><label class="form-label">Prénom</label><input class="form-control" name="prenom" value="<?= e($v['prenom']) ?>" required><div class="invalid-feedback"></div></div>
 <div class="col-12"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" data-rule="email" value="<?= e($v['email']) ?>" required><div class="invalid-feedback"></div></div>
 <div class="col-6"><label class="form-label">Téléphone</label><input class="form-control" name="telephone" value="<?= e($v['telephone']) ?>"></div>
 <div class="col-6"><label class="form-label">Adresse</label><input class="form-control" name="adresse" value="<?= e($v['adresse']) ?>"></div>
 <div class="col-6"><label class="form-label">Mot de passe</label><input class="form-control" type="password" id="mdp" name="mot_de_passe" data-rule="password" required>
  <div class="invalid-feedback"></div><div class="strength"><span></span></div><div class="strength-label"></div></div>
 <div class="col-6"><label class="form-label">Confirmation</label><input class="form-control" type="password" name="confirmation" data-match="#mdp" required><div class="invalid-feedback"></div></div>
 <div class="col-12"><button class="btn btn-dark w-100">S'inscrire</button></div>
</form></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
