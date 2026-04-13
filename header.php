<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="EtherikMind — Guides ésotériques PDF en français. Éveil spirituel, lois invisibles, intelligence du corps humain. Téléchargement immédiat.">
<meta property="og:title" content="EtherikMind — Guides Ésotériques PDF">
<meta property="og:description" content="Des connaissances profondes pour ceux qui cherchent vraiment.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://etherikmind.com/">
<meta name="robots" content="index, follow">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebSite","name":"EtherikMind","url":"https://etherikmind.com","inLanguage":"fr-FR","sameAs":["https://www.instagram.com/etherikmind/","https://www.tiktok.com/@etherikmind","https://www.youtube.com/@EterikMind","https://t.me/+mOwQbZ_jxttiMjg0"]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"ItemList","name":"Collection EtherikMind","itemListElement":[{"@type":"ListItem","position":1,"item":{"@type":"Product","name":"Pack Complet I & II","offers":{"@type":"Offer","price":"31","priceCurrency":"EUR","availability":"https://schema.org/InStock"}}},{"@type":"ListItem","position":2,"item":{"@type":"Product","name":"Volume I","offers":{"@type":"Offer","price":"19","priceCurrency":"EUR","availability":"https://schema.org/InStock"}}},{"@type":"ListItem","position":3,"item":{"@type":"Product","name":"Volume II","offers":{"@type":"Offer","price":"21","priceCurrency":"EUR","availability":"https://schema.org/InStock"}}},{"@type":"ListItem","position":4,"item":{"@type":"Product","name":"Intelligence du Corps Humain","offers":{"@type":"Offer","price":"15","priceCurrency":"EUR","availability":"https://schema.org/InStock"}}}]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Comment recevoir mes guides ?","acceptedAnswer":{"@type":"Answer","text":"Lien de téléchargement immédiat par email."}},{"@type":"Question","name":"Quels appareils ?","acceptedAnswer":{"@type":"Answer","text":"PDF HD tous appareils, hors connexion."}},{"@type":"Question","name":"Pourquoi le pack ?","acceptedAnswer":{"@type":"Answer","text":"€31 au lieu de €40 séparé. Économie de €9."}},{"@type":"Question","name":"Paiement sécurisé ?","acceptedAnswer":{"@type":"Answer","text":"Stripe et PayPal. 100% chiffré."}}]}</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $cart_count = etherikmind_cart_count(); ?>

<div id="pbar" role="progressbar" aria-hidden="true"></div>

<!-- Sticky mobile CTA -->
<div id="sticky-cta">
  <div>
    <div class="sc-title">Pack Complet I &amp; II</div>
    <div class="sc-price"><b>&#8364;31</b><s>&#8364;49</s><span class="sc-badge">&#8722;37&#37;</span></div>
  </div>
  <a class="sc-btn" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-ii-design-premium/' ) ); ?>" id="sc-btn-el">Obtenir &#8212; &#8364;31</a>
</div>

<!-- Notification preuve sociale -->
<div id="sn-notif" role="status" aria-live="polite" aria-atomic="true">
  <div class="sn-av" id="sn-av">MA</div>
  <div class="sn-body">
    <div class="sn-txt" id="sn-txt"><b>Marie A.</b> vient d&#8217;acqu&#233;rir<br>le Pack Complet</div>
    <div class="sn-time" id="sn-time">il y a 2 min</div>
  </div>
  <span class="sn-close" id="sn-close" role="button" tabindex="0" aria-label="Fermer">&#215;</span>
</div>

<!-- ═══════════════════════════════════════
     HEADER — Ultra clean
     Logo | Liens centrés | Panier
════════════════════════════════════════ -->
<header id="site-header">

  <div class="topbar" aria-hidden="true">
    <div class="topbar-track">
      <span class="topbar-item">Prix de lancement &#8212; Pack &#224; <b>&#8364;31</b> au lieu de &#8364;49</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">T&#233;l&#233;chargement imm&#233;diat</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">Paiement s&#233;curis&#233; &#8212; Stripe &amp; PayPal</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">337&#43; pages de savoir</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">Prix de lancement &#8212; Pack &#224; <b>&#8364;31</b> au lieu de &#8364;49</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">T&#233;l&#233;chargement imm&#233;diat</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">Paiement s&#233;curis&#233; &#8212; Stripe &amp; PayPal</span>
      <span class="topbar-sep">&#9670;</span>
      <span class="topbar-item">337&#43; pages de savoir</span>
      <span class="topbar-sep">&#9670;</span>
    </div>
  </div>

  <nav class="navbar">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="EtherikMind">
      <svg class="logo-mark" width="32" height="32" viewBox="0 0 38 38" fill="none" aria-hidden="true">
        <circle cx="19" cy="19" r="17.5" stroke="#C07818" stroke-width="0.7" opacity="0.6"/>
        <circle cx="19" cy="19" r="6.5" stroke="#C07818" stroke-width="0.75" fill="none" opacity="0.85"/>
        <circle cx="19" cy="12.5" r="6.5" stroke="#C07818" stroke-width="0.55" fill="none" opacity="0.6"/>
        <circle cx="24.63" cy="15.75" r="6.5" stroke="#C07818" stroke-width="0.55" fill="none" opacity="0.6"/>
        <circle cx="24.63" cy="22.25" r="6.5" stroke="#C07818" stroke-width="0.55" fill="none" opacity="0.6"/>
        <circle cx="19" cy="25.5" r="6.5" stroke="#C07818" stroke-width="0.55" fill="none" opacity="0.6"/>
        <circle cx="13.37" cy="22.25" r="6.5" stroke="#C07818" stroke-width="0.55" fill="none" opacity="0.6"/>
        <circle cx="13.37" cy="15.75" r="6.5" stroke="#C07818" stroke-width="0.55" fill="none" opacity="0.6"/>
        <polygon points="19,8 26.5,22 11.5,22" fill="none" stroke="#C07818" stroke-width="0.55" opacity="0.55"/>
        <polygon points="19,30 11.5,16 26.5,16" fill="none" stroke="#C07818" stroke-width="0.55" opacity="0.55"/>
        <circle cx="19" cy="19" r="1.8" fill="#fff" opacity="0.95"/>
        <circle cx="19" cy="19" r="3.2" fill="none" stroke="#FFD050" stroke-width="0.5" opacity="0.45"/>
      </svg>
      <span class="logo-name">Etherik<em>Mind</em></span>
    </a>

    <!-- Liens centrés (desktop) -->
    <ul class="nav-links">
      <li><a href="#guides">Guides</a></li>
      <li><a href="#contenu">Aper&#231;u</a></li>
      <li><a href="#avis">Avis</a></li>
      <li><a href="#propos">&#192; propos</a></li>
      <li><a href="#faq">FAQ</a></li>
    </ul>

    <!-- Droite : Panier + Burger (rien d'autre) -->
    <div class="nav-end">
      <button id="cart-toggle" class="cart-toggle" aria-label="Panier">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        <span class="cart-count"<?php if ( $cart_count < 1 ) echo ' style="display:none"'; ?>><?php echo esc_html( $cart_count ); ?></span>
      </button>
      <button id="nav-ham" class="nav-ham" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>

  </nav>
</header>

<!-- Menu mobile (hors header) -->
<div id="nav-overlay" aria-hidden="true">
  <a class="nm-cta" href="https://etherikmind.com/le-livre-du-savoir-i-ii-design-premium">Le Livre du Savoir I & II</a>
  <a class="nm-cta" href="https://etherikmind.com/le-livre-du-savoir-i-design-premium">Le Livre du Savoir I</a>
  <a class="nm-cta" href="https://etherikmind.com/lintelligence-du-corps-humain-design-premium">L’Intelligence du Corps</a>
  <a class="nm-cta" href="https://etherikmind.com/boutique">Boutique</a>	
  <a class="nm-cta" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-ii-design-premium/' ) ); ?>" id="nm-cta-btn">Obtenir le pack &#8212; &#8364;31</a>
</div>

<!-- Cart drawer -->
<div id="cart-drawer" class="cart-drawer" aria-hidden="true">
  <div class="cart-drawer-overlay" id="cart-overlay"></div>
  <div class="cart-drawer-panel">
    <div class="cart-drawer-header">
      <h3>Panier</h3>
      <button id="cart-close" type="button" aria-label="Fermer">&#10005;</button>
    </div>
    <div class="cart-drawer-content">
      <?php if ( function_exists( 'woocommerce_mini_cart' ) ) woocommerce_mini_cart(); ?>
    </div>
    <div class="apple-footer">
      <div class="apple-total">
        <span>Total</span>
        <strong class="cart-total"><?php echo ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_total() : '0,00&nbsp;€'; ?></strong>
      </div>
      <div class="apple-actions">
        <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="apple-btn secondary">Voir le panier</a>
        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="apple-btn primary">Commander</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<main id="page-content">
