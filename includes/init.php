<?php
// Chargé en premier par toutes les pages : session, connexion, fonctions utiles
session_start();
define('BASE', '/bijouterie');   // dossier du site dans htdocs
require __DIR__ . '/../config/database.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n) { return number_format((float)$n, 2, ',', ' ') . ' MAD'; }
function redirect($u) { header('Location: ' . BASE . '/' . $u); exit; }
function flash($m = null, $t = 'success') {
    if ($m !== null) { $_SESSION['flash'] = [$m, $t]; return; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
// Protection CSRF pour tous les formulaires POST
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Requête invalide.');
    }
}
function is_admin()  { return ($_SESSION['role'] ?? '') === 'admin'; }
function is_client() { return ($_SESSION['role'] ?? '') === 'client'; }
function require_client() {
    if (!is_client()) { flash('Connectez-vous pour continuer.', 'warning'); redirect('connexion.php'); }
}
function require_admin() { if (!is_admin()) redirect('connexion.php'); }

function statuts() {
    return ['en_attente' => ['En attente', 'warning'], 'confirmee' => ['Confirmée', 'info'],
            'expediee' => ['Expédiée', 'primary'], 'livree' => ['Livrée', 'success'],
            'annulee' => ['Annulée', 'danger']];
}
function badge($s) { [$l, $c] = statuts()[$s]; return '<span class="badge bg-' . $c . '">' . $l . '</span>'; }

function product_img($file, $class = '') {
    if ($file && is_file(__DIR__ . '/../uploads/' . $file))
        return '<img src="' . BASE . '/uploads/' . e($file) . '" class="' . $class . '" alt="">';
    return '<div class="ph ' . $class . '">💎</div>';
}
function product_card($p) {
    $url = BASE . '/produit.php?id=' . (int)$p['id_produit'];
    return '<div class="col-6 col-md-4 col-lg-3"><div class="card h-100 shadow-sm">'
        . '<a href="' . $url . '">' . product_img($p['image'], 'card-img-top') . '</a>'
        . '<div class="card-body d-flex flex-column"><small class="text-muted">' . e($p['cat'] ?? '') . '</small>'
        . '<h6 class="card-title">' . e($p['nom']) . '</h6><div class="mt-auto">'
        . '<div class="fw-bold">' . money($p['prix']) . '</div>'
        . ($p['stock'] > 0 ? '<a class="btn btn-sm btn-dark mt-2" href="' . $url . '">Voir</a>'
                           : '<span class="badge bg-secondary mt-2">Rupture</span>')
        . '</div></div></div></div>';
}
// Contenu du panier (stocké en session : [id_produit => quantité])
function cart_items($pdo) {
    $items = []; $total = 0;
    $ids = array_keys($_SESSION['panier'] ?? []);
    if ($ids) {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $st = $pdo->prepare("SELECT * FROM produit WHERE id_produit IN ($in)");
        $st->execute($ids);
        foreach ($st->fetchAll() as $p) {
            $p['qte'] = $_SESSION['panier'][$p['id_produit']];
            $p['sous'] = $p['qte'] * $p['prix'];
            $total += $p['sous']; $items[] = $p;
        }
    }
    return [$items, $total];
}
