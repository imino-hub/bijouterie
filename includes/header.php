<?php $hdr_nb = array_sum($_SESSION['panier'] ?? []); $hdr_flash = flash(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Bijouterie') ?> | Éclat Bijoux</title>
<script>document.documentElement.classList.add('js');</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= BASE ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
 <div class="container">
  <a class="navbar-brand" href="<?= BASE ?>/index.php">💎 Éclat Bijoux</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <ul class="navbar-nav me-auto">
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/index.php">Accueil</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/produits.php">Catalogue</a></li>
   </ul>
   <form class="d-flex me-lg-3" action="<?= BASE ?>/produits.php">
    <input class="nav-search" name="q" placeholder="Rechercher…" aria-label="Rechercher">
   </form>
   <ul class="navbar-nav align-items-lg-center">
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
    <li class="nav-item"><a class="nav-link" href="<?= BASE ?>/panier.php">🛒 Panier <span class="pill"><?= $hdr_nb ?></span></a></li>
   </ul>
  </div>
 </div>
</nav>
<div id="toasts" aria-live="polite"></div>
<?php if ($hdr_flash): ?>
 <div class="flash-data" hidden data-type="<?= e($hdr_flash[1]) ?>" data-msg="<?= e($hdr_flash[0]) ?>"></div>
 <noscript><div class="alert alert-<?= e($hdr_flash[1]) ?>"><?= e($hdr_flash[0]) ?></div></noscript>
<?php endif; ?>
<main class="container py-4">
