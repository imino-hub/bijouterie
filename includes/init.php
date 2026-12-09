<?php
// Chargé en premier par toutes les pages : session, connexion, fonctions utiles
session_start();
define('BASE', '/bijouterie');   // dossier du site dans htdocs
// Vidéo de fond de la bannière d'accueil : collez ici le lien DIRECT d'un fichier .mp4
// (laisser '' pour garder le fond rose). Exemple : 'https://monsite.com/video.mp4'
define('HERO_VIDEO', '');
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

// Image d'un produit : URL externe (http/https) ou, à défaut, repère rose
function product_img($file, $class = '') {
    if ($file && preg_match('#^https?://#i', $file))
        return '<img src="' . e($file) . '" class="' . $class . '" alt="" loading="lazy" referrerpolicy="no-referrer" data-fallback>';
    if ($file && is_file(__DIR__ . '/../uploads/' . $file))
        return '<img src="' . BASE . '/uploads/' . e($file) . '" class="' . $class . '" alt="">';
    return '<div class="ph ' . $class . '">💎</div>';
}
// Icônes Lucide (trait fin) en SVG intégré : Gift, Gem, HeartHandshake
function icone($nom) {
    $d = [
        'gift' => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>',
        'gem' => '<path d="M6 3h12l4 6-10 13L2 9Z"/><path d="M11 3 8 9l4 13 4-13-3-6"/><path d="M2 9h20"/>',
        'handshake' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66"/><path d="m18 15-2-2"/><path d="m15 18-2-2"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d[$nom] . '</svg>';
}
function product_card($p) {
    $url = BASE . '/produit.php?id=' . (int)$p['id_produit'];
    return '<div class="col-6 col-md-4 col-lg-3 pcol reveal" data-nom="' . e(mb_strtolower($p['nom'])) . '"><div class="card pcard h-100">'
        . '<a class="pimg" href="' . $url . '">' . product_img($p['image'], 'card-img-top') . '</a>'
        . '<div class="card-body d-flex flex-column"><small class="text-muted">' . e($p['cat'] ?? '') . '</small>'
        . '<h6 class="card-title">' . e($p['nom']) . '</h6><div class="mt-auto">'
        . '<div class="price">' . money($p['prix']) . '</div>'
        . ($p['stock'] > 0 ? '<a class="btn btn-sm btn-dark mt-2" href="' . $url . '">Voir</a>'
                           : '<span class="badge bg-secondary mt-2">Rupture</span>')
        . '</div></div></div></div>';
}
// Cookies : le choix du visiteur est stocké dans le cookie « cookie_consent » (écrit par app.js)
function consent($cle) {
    $c = json_decode($_COOKIE['cookie_consent'] ?? '', true);
    return !empty($c[$cle]);
}
// Cookie de préférences « vus » : ids des derniers produits consultés (si le visiteur a accepté)
function memoriser_vu($id) {
    if (!consent('prefs')) return;
    $vus = array_filter(array_map('intval', explode(',', $_COOKIE['vus'] ?? '')));
    $vus = array_slice(array_unique(array_merge([(int)$id], $vus)), 0, 4);
    setcookie('vus', implode(',', $vus), ['expires' => time() + 30 * 86400, 'path' => '/', 'samesite' => 'Lax', 'httponly' => true]);
}
function derniers_vus($pdo) {
    if (!consent('prefs')) return [];
    $ids = array_filter(array_map('intval', explode(',', $_COOKIE['vus'] ?? '')));
    if (!$ids) return [];
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = $pdo->prepare("SELECT p.*, c.libelle AS cat FROM produit p JOIN categorie c ON c.id_categorie = p.id_categorie WHERE p.id_produit IN ($in)");
    $st->execute(array_values($ids));
    return $st->fetchAll();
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
