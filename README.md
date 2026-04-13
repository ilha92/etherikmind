# EtherikMind — Thème WordPress v2.0

## Structure du thème

```
etherikmind-theme/
├── style.css          ← Design System v5.0 (palette or vibrante)
├── functions.php      ← Config, scripts, WooCommerce fragments
├── header.php         ← <head>, SEO, header, navbar, cart drawer
├── footer.php         ← Follow strip, footer, wp_footer()
├── front-page.php     ← Landing page complète (héro → FAQ)
├── index.php          ← Template de secours
├── main.js            ← Interactions, animations, panier
└── README.md          ← Ce fichier
```

## Corrections v2.0

1. **$count non défini** — Ajout `etherikmind_cart_count()` helper, appelé avant tout usage
2. **Hamburger manquant** — Bouton `#nav-ham` ajouté dans le header
3. **`<button>` dans `<a>`** — HTML invalide corrigé, tous les CTA sont des `<a class="btn">`
4. **Sélecteur badge panier** — Unifié vers `.cart-count` (fragments + jQuery + HTML)
5. **Cart drawer overlay** — Overlay sombre cliquable + panneau glissant
6. **JS closure cassée** — IIFE propre, jQuery séparé
7. **Palette or terne** → Palette vibrante rehaussée (#C07818, etc.)
8. **SVG géométries** — Couleurs upgradées par couche (E09820/F4B830/FFD050)
9. **Animations trop lentes** — 90s/60s/130s/40s
10. **Couleur boutons WordPress** — Force `!important` sur :link/:visited
11. **Duplicate JS** — Script footer supprimé (déjà dans main.js via enqueue)
12. **URL Volume II** — Corrigée vers `/eveil-spirituel-volume-ii/`
13. **WooCommerce styles** — Désactivés par défaut (le thème gère tout)

## Installation

### 1. Préparer le thème
Les fichiers sont prêts à l'emploi. `style.css` contient déjà le CSS complet.

### 2. Uploader sur WordPress

**Option A — Via l'admin WordPress :**
- Compresse le dossier en `.zip`
- Apparence → Thèmes → Ajouter → Téléverser → Activer

**Option B — Via Hostinger File Manager :**
- Dépose le dossier dans `wp-content/themes/`
- Active dans Apparence → Thèmes

### 3. Configurer la page d'accueil
1. Pages → Ajouter → "Accueil" (vide)
2. Réglages → Lecture → "Une page statique" → Accueil
3. Enregistrer

## Produits WooCommerce requis

| Produit | Slug |
|---|---|
| Pack Complet I & II | `le-livre-du-savoir-i-ii-design-premium` |
| Volume I | `le-livre-du-savoir-i-design-premium` |
| Volume II | `eveil-spirituel-volume-ii` |
| Intelligence du Corps | `lintelligence-du-corps-humain-design-premium` |

## Notes
- Copyright auto via `<?php echo date('Y'); ?>`
- Newsletter nécessite un service email (Mailchimp, Brevo, Systeme.io)
- Les URL utilisent `home_url()` pour compatibilité multi-environnement
