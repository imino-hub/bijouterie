</main>
<footer class="site-footer">
 <div class="container">
  <div class="row g-4">
   <div class="col-md-4"><h6>💎 Éclat Bijoux</h6><p>Bagues, colliers, bracelets et boucles d'oreilles en or et en argent, choisis avec soin.</p></div>
   <div class="col-md-4"><h6>Navigation</h6>
    <a href="<?= BASE ?>/produits.php">Catalogue</a><br><a href="<?= BASE ?>/panier.php">Mon panier</a><br>
    <a href="<?= BASE ?>/mes_commandes.php">Mes commandes</a><br><a href="#" id="ck-open">Gérer les cookies</a></div>
   <div class="col-md-4"><h6>Contact</h6><p>contact@eclat-bijoux.ma<br>Lundi – samedi, 9h – 18h</p></div>
  </div>
  <div class="copy">© <?= date('Y') ?> Éclat Bijoux — projet académique</div>
 </div>
</footer>
<button id="haut" aria-label="Retour en haut">↑</button>

<div id="cookie-banner" class="cookie-banner" hidden role="dialog" aria-label="Gestion des cookies">
 <strong>🍪 Ce site utilise des cookies</strong>
 <p>Les cookies nécessaires font fonctionner le panier et la connexion. Les cookies de préférences mémorisent les derniers bijoux que vous avez consultés.</p>
 <div class="cookie-actions">
  <button id="ck-refuse" class="btn btn-outline-dark btn-sm">Tout refuser</button>
  <button id="ck-custom" class="btn btn-outline-secondary btn-sm">Personnaliser</button>
  <button id="ck-accept" class="btn btn-dark btn-sm">Tout accepter</button>
 </div>
 <div id="ck-panel" class="cookie-panel" hidden>
  <label><input type="checkbox" checked disabled> <span>Nécessaires<small>Session (panier, connexion) et sécurité des formulaires. Toujours actifs.</small></span></label>
  <label><input type="checkbox" id="ck-prefs"> <span>Préférences<small>Mémorise vos derniers produits consultés pendant 30 jours.</small></span></label>
  <button id="ck-save" class="btn btn-dark btn-sm">Enregistrer mon choix</button>
 </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE ?>/assets/js/app.js"></script>
</body>
</html>
