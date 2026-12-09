/* =====================================================================
   ÉCLAT BIJOUX — JavaScript du site (aucune bibliothèque, tout est natif)
   Fonctions : navbar, animations, retour en haut, toasts, quantités,
   panier en direct, filtre instantané, zoom image, validation des
   formulaires, bandeau de cookies.
   ===================================================================== */
document.addEventListener('DOMContentLoaded', () => {
  initNavbar(); initReveal(); initBackToTop(); initFlash(); initSteppers();
  initLiveFilter(); initZoom(); initValidation(); initCookies(); initImages(); initVideo();
});

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const fmt = n => new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n) + ' MAD';

/* 1. Barre de navigation : ombre quand on descend dans la page */
function initNavbar() {
  const nav = $('.site-nav'); if (!nav) return;
  const maj = () => nav.classList.toggle('scrolled', window.scrollY > 10);
  window.addEventListener('scroll', maj, { passive: true }); maj();
}

/* 2. Apparition des éléments au défilement (IntersectionObserver) */
function initReveal() {
  const items = $$('.reveal');
  if (!('IntersectionObserver' in window)) { items.forEach(i => i.classList.add('visible')); return; }
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  items.forEach((el, i) => { el.style.transitionDelay = (i % 4) * 80 + 'ms'; obs.observe(el); });
}

/* 3. Bouton « retour en haut » */
function initBackToTop() {
  const b = $('#haut'); if (!b) return;
  window.addEventListener('scroll', () => b.classList.toggle('show', window.scrollY > 400), { passive: true });
  b.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

/* 4. Notifications (toasts) : les messages PHP « flash » deviennent des toasts */
function toast(msg, type = 'success') {
  const box = $('#toasts'); if (!box) return;
  const t = document.createElement('div');
  t.className = 'toast-msg ' + type; t.textContent = msg; box.appendChild(t);
  setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 400); }, 4000);
}
function initFlash() {
  $$('.flash-data').forEach(f => { toast(f.dataset.msg, f.dataset.type); f.remove(); });
}

/* 5. Sélecteur de quantité : boutons − et + (respecte min et max du champ) */
function initSteppers() {
  $$('.qty').forEach(q => {
    const input = $('input', q);
    q.addEventListener('click', e => {
      const btn = e.target.closest('button[data-step]'); if (!btn) return;
      const min = input.min !== '' ? +input.min : 0;
      const max = input.max !== '' ? +input.max : Infinity;
      let v = (parseInt(input.value, 10) || 0) + parseInt(btn.dataset.step, 10);
      if (v > max) { toast('Stock maximum atteint (' + max + ').', 'warning'); v = max; }
      input.value = Math.max(min, v);
      input.dispatchEvent(new Event('input', { bubbles: true }));
    });
    input.addEventListener('input', majPanier);
  });
}
/* Panier : recalcule les sous-totaux et le total sans recharger la page */
function majPanier() {
  const total = $('#total'); if (!total) return;
  let somme = 0;
  $$('tr[data-prix]').forEach(tr => {
    const qte = parseInt($('input[name=qte]', tr).value, 10) || 0;
    const s = qte * parseFloat(tr.dataset.prix);
    $('.sous', tr).textContent = fmt(s); somme += s;
  });
  total.textContent = fmt(somme);
}

/* 6. Catalogue : filtre instantané sur les produits affichés */
function initLiveFilter() {
  const champ = $('#filtreLive'); if (!champ) return;
  const cartes = $$('.pcol'), compteur = $('#compteur'), vide = $('#aucun');
  const filtrer = () => {
    const mot = champ.value.trim().toLowerCase(); let n = 0;
    cartes.forEach(c => { const ok = c.dataset.nom.includes(mot); c.style.display = ok ? '' : 'none'; if (ok) n++; });
    compteur.textContent = n + (n > 1 ? ' bijoux' : ' bijou');
    vide.hidden = n !== 0;
  };
  champ.addEventListener('input', filtrer); filtrer();
}

/* 7. Fiche produit : zoom au survol (l'image suit la souris) */
function initZoom() {
  $$('.zoom').forEach(z => {
    const img = $('img, .ph', z);
    z.addEventListener('mouseenter', () => z.classList.add('on'));
    z.addEventListener('mouseleave', () => z.classList.remove('on'));
    z.addEventListener('mousemove', e => {
      const r = z.getBoundingClientRect();
      img.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
    });
  });
}

/* 8. Validation des formulaires (data-validate) + force du mot de passe */
function erreur(champ, msg) {
  const fb = champ.parentElement.querySelector('.invalid-feedback');
  champ.classList.toggle('is-invalid', !!msg); champ.classList.toggle('is-valid', !msg && champ.value !== '');
  if (fb) fb.textContent = msg || '';
  return !msg;
}
function verifier(c) {
  const v = c.value.trim();
  if (c.required && !v) return erreur(c, 'Ce champ est obligatoire.');
  if (c.dataset.rule === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return erreur(c, 'Adresse e-mail invalide.');
  if (c.dataset.rule === 'password' && v.length < 8) return erreur(c, 'Au moins 8 caractères.');
  if (c.dataset.match && c.value !== $(c.dataset.match).value) return erreur(c, 'Les mots de passe ne correspondent pas.');
  return erreur(c, '');
}
function force(mdp) {
  let s = 0;
  if (mdp.length >= 8) s++; if (/[A-Z]/.test(mdp)) s++; if (/\d/.test(mdp)) s++; if (/[^A-Za-z0-9]/.test(mdp)) s++;
  return s;
}
function initValidation() {
  $$('form[data-validate]').forEach(form => {
    const champs = $$('input[required]', form);
    champs.forEach(c => { c.addEventListener('blur', () => verifier(c)); c.addEventListener('input', () => c.classList.contains('is-invalid') && verifier(c)); });
    form.addEventListener('submit', e => {
      const tous = champs.map(verifier);
      if (tous.includes(false)) { e.preventDefault(); toast('Veuillez corriger les champs en rouge.', 'danger'); }
    });
    const mdp = $('#mdp', form), barre = $('.strength span', form), lab = $('.strength-label', form);
    if (mdp && barre) mdp.addEventListener('input', () => {
      const s = force(mdp.value);
      barre.style.width = s * 25 + '%';
      barre.style.background = ['#ccc', '#c0392b', '#e0a030', '#8bbf6a', '#5a9e6f'][s];
      lab.textContent = mdp.value ? ['', 'Faible', 'Moyen', 'Bon', 'Excellent'][s] : '';
    });
  });
}

/* 9. Cookies : bandeau de consentement, choix enregistré 180 jours */
function lireCookie(nom) {
  const m = document.cookie.split('; ').find(c => c.startsWith(nom + '='));
  return m ? decodeURIComponent(m.split('=')[1]) : null;
}
function ecrireCookie(nom, valeur, jours) {
  const d = new Date(Date.now() + jours * 864e5).toUTCString();
  document.cookie = nom + '=' + encodeURIComponent(valeur) + '; expires=' + d + '; path=/; SameSite=Lax';
}
function initCookies() {
  const bandeau = $('#cookie-banner'); if (!bandeau) return;
  const panneau = $('#ck-panel'), prefs = $('#ck-prefs');
  const enregistrer = choix => {
    ecrireCookie('cookie_consent', JSON.stringify(choix), 180);
    if (!choix.prefs) ecrireCookie('vus', '', -1);   // refus : on efface le cookie de préférences
    bandeau.hidden = true;
    toast('Vos préférences de cookies sont enregistrées.');
  };
  if (!lireCookie('cookie_consent')) bandeau.hidden = false;
  $('#ck-accept').addEventListener('click', () => enregistrer({ necessaires: true, prefs: true }));
  $('#ck-refuse').addEventListener('click', () => enregistrer({ necessaires: true, prefs: false }));
  $('#ck-custom').addEventListener('click', () => { panneau.hidden = !panneau.hidden; });
  $('#ck-save').addEventListener('click', () => enregistrer({ necessaires: true, prefs: prefs.checked }));
  $('#ck-open').addEventListener('click', e => {
    e.preventDefault();
    const c = JSON.parse(lireCookie('cookie_consent') || '{}'); prefs.checked = !!c.prefs;
    bandeau.hidden = false; panneau.hidden = false;
  });
}

/* 10. Images par URL : repère rose si le lien est cassé + aperçu dans l'admin */
function initImages() {
  document.addEventListener('error', e => {
    const img = e.target;
    if (!(img instanceof HTMLImageElement) || !img.hasAttribute('data-fallback')) return;
    const ph = document.createElement('div');
    ph.className = 'ph ' + img.className; ph.textContent = '💎';
    img.replaceWith(ph);
  }, true);
  const champ = $('#imageUrl'), apercu = $('#imagePreview'); if (!champ) return;
  const maj = () => {
    const url = champ.value.trim();
    if (!/^https?:\/\//i.test(url)) { apercu.style.display = 'none'; return; }
    apercu.src = url;
  };
  apercu.addEventListener('load', () => { apercu.style.display = 'block'; });
  apercu.addEventListener('error', () => { apercu.style.display = 'none'; });
  champ.addEventListener('input', maj); maj();
}

/* 11. Vidéo de la bannière : on la met en pause si le visiteur préfère moins d'animations */
function initVideo() {
  const v = $('.hero-video'); if (!v) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) v.pause();
  v.play().catch(() => {});   // certains navigateurs bloquent l'autoplay : on ignore l'erreur
}
