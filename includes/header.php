<?php $hdr_nb = array_sum($_SESSION['panier'] ?? []); $hdr_flash = flash(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Bijouterie') ?> | Éclat Bijoux</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= BASE ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
 <div class="container">
  <a class="navbar-brand" href="<?= BASE ?>/index.php">💎 Éclat Bijoux</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <ul class="navbar-nav me-auto">
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/index.php">Accueil</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/produits.php">Catalogue</a></li>
   </ul>
   <form class="d-flex me-3" action="<?= BASE ?>/produits.php">
    <input class="form-control form-control-sm" name="q" placeholder="Rechercher…">
   </form>
   <ul class="navbar-nav">
    <?php if (is_admin()): ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/admin/index.php">Administration</a></li>
    <?php elseif (is_client()): ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/mes_commandes.php">Mes commandes</a></li>
    <?php endif; ?>
    <?php if (!empty($_SESSION['user_id'])): ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/deconnexion.php">Déconnexion (<?= e($_SESSION['nom']) ?>)</a></li>
    <?php else: ?>
     <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/connexion.php">Connexion</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/inscription.php">Inscription</a></li>
    <?php endif; ?>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/panier.php">🛒 Panier <span class="badge bg-light text-dark"><?= $hdr_nb ?></span></a></li>
   </ul>
  </div>
 </div>
</nav>
<main class="container py-4">
<?php if ($hdr_flash): ?><div class="alert alert-<?= $hdr_flash[1] ?>"><?= e($hdr_flash[0]) ?></div><?php endif; ?>
