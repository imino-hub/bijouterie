<?php
require __DIR__ . '/includes/init.php';
csrf_check();
$title = 'Connexion'; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('SELECT u.*, a.id_utilisateur AS est_admin, c.id_utilisateur AS est_client
        FROM utilisateur u LEFT JOIN admin a ON a.id_utilisateur = u.id_utilisateur
        LEFT JOIN client c ON c.id_utilisateur = u.id_utilisateur WHERE u.email = ?');
    $st->execute([trim($_POST['email'] ?? '')]); $u = $st->fetch();
    if ($u && password_verify($_POST['mot_de_passe'] ?? '', $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id_utilisateur'];
        $_SESSION['nom']     = $u['nom'];
        $_SESSION['role']    = $u['est_admin'] ? 'admin' : 'client';
        redirect($u['est_admin'] ? 'admin/index.php' : 'index.php');
    }
    $err = 'E-mail ou mot de passe incorrect.';
}
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-4">
<h2 class="mb-3">Connexion</h2>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" data-validate novalidate><?= csrf_field() ?>
 <div class="mb-3"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" data-rule="email" required><div class="invalid-feedback"></div></div>
 <div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" type="password" name="mot_de_passe" required><div class="invalid-feedback"></div></div>
 <button class="btn btn-dark w-100">Se connecter</button>
</form>
<p class="mt-3 text-center"><a href="inscription.php">Créer un compte</a></p>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
