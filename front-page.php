<?php get_header(); ?>

<!-- ══════ HERO ══════ -->
<section class="hero" id="top" aria-label="EtherikMind — Page principale">
  <div class="hero-geo" aria-hidden="true">
    <svg width="min(960px, 94vw)" height="min(960px, 94vw)" viewBox="0 0 960 960" fill="none" xmlns="http://www.w3.org/2000/svg">
      <!-- geo-a : Hexagone + Fleur de Vie extérieure -->
      <g class="geo-a" transform-origin="480 480">
        <circle cx="480" cy="480" r="456" stroke="#E09820" stroke-width="0.5" opacity="0.15"/>
        <polygon points="480,24 878,252 878,708 480,936 82,708 82,252" fill="none" stroke="#E09820" stroke-width="0.4" opacity="0.12"/>
        <circle cx="480" cy="24"  r="2.5" fill="#E09820" opacity="0.18"/>
        <circle cx="878" cy="252" r="2.5" fill="#E09820" opacity="0.18"/>
        <circle cx="878" cy="708" r="2.5" fill="#E09820" opacity="0.18"/>
        <circle cx="480" cy="936" r="2.5" fill="#E09820" opacity="0.18"/>
        <circle cx="82"  cy="708" r="2.5" fill="#E09820" opacity="0.18"/>
        <circle cx="82"  cy="252" r="2.5" fill="#E09820" opacity="0.18"/>
      </g>
      <!-- geo-b : Cube de Métatron + Étoile de David -->
      <g class="geo-b" transform-origin="480 480">
        <circle cx="480" cy="480" r="320" stroke="#E09820" stroke-width="0.45" opacity="0.11"/>
        <polygon points="480,160 738,628 222,628" fill="none" stroke="#E09820" stroke-width="0.4" opacity="0.14"/>
        <polygon points="480,800 222,332 738,332" fill="none" stroke="#E09820" stroke-width="0.4" opacity="0.14"/>
        <line x1="480" y1="160" x2="480" y2="800" stroke="#E09820" stroke-width="0.3" opacity="0.08"/>
        <line x1="222" y1="332" x2="738" y2="628" stroke="#E09820" stroke-width="0.3" opacity="0.08"/>
        <line x1="738" y1="332" x2="222" y2="628" stroke="#E09820" stroke-width="0.3" opacity="0.08"/>
      </g>
      <!-- geo-c : Pentagramme -->
      <g class="geo-c" transform-origin="480 480">
        <circle cx="480" cy="480" r="196" stroke="#F4B830" stroke-width="0.4" opacity="0.14"/>
        <polygon points="480,284 667,415 598,630 362,630 293,415" fill="none" stroke="#F4B830" stroke-width="0.35" opacity="0.16"/>
        <line x1="480" y1="284" x2="598" y2="630" stroke="#F4B830" stroke-width="0.25" opacity="0.10"/>
        <line x1="480" y1="284" x2="362" y2="630" stroke="#F4B830" stroke-width="0.25" opacity="0.10"/>
        <line x1="667" y1="415" x2="362" y2="630" stroke="#F4B830" stroke-width="0.25" opacity="0.10"/>
        <line x1="667" y1="415" x2="293" y2="415" stroke="#F4B830" stroke-width="0.25" opacity="0.10"/>
        <line x1="598" y1="630" x2="293" y2="415" stroke="#F4B830" stroke-width="0.25" opacity="0.10"/>
      </g>
      <!-- geo-d : Fleur de Vie intérieure -->
      <g class="geo-d" transform-origin="480 480">
        <circle cx="480" cy="480" r="88" stroke="#FFD050" stroke-width="0.5" opacity="0.18"/>
        <circle cx="480" cy="392" r="88" stroke="#FFD050" stroke-width="0.3" fill="none" opacity="0.12"/>
        <circle cx="556" cy="436" r="88" stroke="#FFD050" stroke-width="0.3" fill="none" opacity="0.12"/>
        <circle cx="556" cy="524" r="88" stroke="#FFD050" stroke-width="0.3" fill="none" opacity="0.12"/>
        <circle cx="480" cy="568" r="88" stroke="#FFD050" stroke-width="0.3" fill="none" opacity="0.12"/>
        <circle cx="404" cy="524" r="88" stroke="#FFD050" stroke-width="0.3" fill="none" opacity="0.12"/>
        <circle cx="404" cy="436" r="88" stroke="#FFD050" stroke-width="0.3" fill="none" opacity="0.12"/>
      </g>
      <!-- Bindu central -->
      <circle cx="480" cy="480" r="36" fill="none" stroke="#FFD050" stroke-width="0.6" opacity="0.25"/>
      <circle cx="480" cy="480" r="18" fill="none" stroke="#FFD050" stroke-width="0.5" opacity="0.30"/>
      <circle cx="480" cy="480" r="6"  fill="#FFFFFF" opacity="0.5"/>
      <circle cx="480" cy="480" r="2.5" fill="#FFFFFF" opacity="0.9"/>
    </svg>
  </div>

  <p class="h-chip">Connaissance &nbsp;&#xB7;&nbsp; &#201;veil &nbsp;&#xB7;&nbsp; Transformation</p>
  <h1 class="h-title">Etherik<em>Mind</em></h1>
  <div class="h-rule" aria-hidden="true"></div>
  <p class="h-sub">Des guides pour ceux qui cherchent vraiment.</p>

  <div class="h-identity">
    <p>Tu ressentais depuis longtemps qu&#8217;<strong>il existe quelque chose de plus</strong> &#8212; des v&#233;rit&#233;s sur l&#8217;esprit, le corps, et les lois invisibles qui structurent notre r&#233;alit&#233;. <strong>Ces guides sont &#233;crits pour toi.</strong></p>
  </div>

  <div class="h-btns">
    <a class="btn btn-dark" href="<?php echo esc_url( home_url( '/boutique/' ) ); ?>" id="hero-cta">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
      <span>D&#233;couvrir les guides</span>
    </a>
    <a class="btn btn-ghost" href="#vision" id="hero-vision">Notre vision</a>
  </div>

  <div class="h-promo">
    <div class="promo-badge">
      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
      Pack complet &#8364;31 &#8212; Prix normal &#8364;49
    </div>
    <div class="countdown" aria-label="Compte à rebours de l'offre">
      Expire dans&nbsp;:
      <div class="cd-unit"><span class="cd-num" id="cdH">23</span><span class="cd-lbl">h</span></div>
      <span class="cd-sep">:</span>
      <div class="cd-unit"><span class="cd-num" id="cdM">47</span><span class="cd-lbl">min</span></div>
      <span class="cd-sep">:</span>
      <div class="cd-unit"><span class="cd-num" id="cdS">12</span><span class="cd-lbl">sec</span></div>
    </div>
  </div>

  <div class="h-proof">
    <div class="proof-pill"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Paiement s&#233;curis&#233;</div>
    <div class="proof-dot" aria-hidden="true"></div>
    <div class="proof-pill"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>PDF haute qualit&#233;</div>
    <div class="proof-dot" aria-hidden="true"></div>
    <div class="proof-pill"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>Acc&#232;s imm&#233;diat</div>
    <div class="proof-dot" aria-hidden="true"></div>
    <div class="proof-pill"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>&#43;1&#8239;200 lecteurs</div>
  </div>

  <div class="h-scroll" aria-hidden="true">
    <div class="scroll-bar"></div>
    <span>Explorer</span>
  </div>
</section>

<!-- ══════ TRUST STRIP ══════ -->
<div class="trust" role="list" aria-label="Engagements EtherikMind">
  <div class="trust-row">
    <div class="trust-cell" role="listitem"><div class="trust-ico" aria-hidden="true"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><div class="trust-txt"><b>Paiement s&#233;curis&#233;</b><span>Stripe &amp; PayPal</span></div></div>
    <div class="trust-cell" role="listitem"><div class="trust-ico" aria-hidden="true"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg></div><div class="trust-txt"><b>T&#233;l&#233;chargement imm&#233;diat</b><span>Acc&#232;s en moins d&#8217;1 min</span></div></div>
    <div class="trust-cell" role="listitem"><div class="trust-ico" aria-hidden="true"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div class="trust-txt"><b>PDF HD tous appareils</b><span>Mobile, tablette, PC</span></div></div>
    <div class="trust-cell" role="listitem"><div class="trust-ico" aria-hidden="true"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg></div><div class="trust-txt"><b>337&#43; pages exclusives</b><span>Contenu introuvable ailleurs</span></div></div>
  </div>
</div>

<!-- ══════ DOULEUR → SOLUTION ══════ -->
<section class="s s-sand" id="vision" aria-label="Pourquoi EtherikMind">
  <div class="s-in">
    <div class="pain-wrap">
      <div data-r>
        <div class="tag">Tu te reconnais ici&#8239;?</div>
        <h2 class="h2">Tu cherches des r&#233;ponses que personne ne te donne <em>vraiment.</em></h2>
        <div class="pain-list">
          <div class="pain-row"><div class="pain-chk" aria-hidden="true"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div><p>Tu ressens que le monde qu&#8217;on t&#8217;a d&#233;crit ne <b>correspond pas &#224; ce que tu per&#231;ois vraiment.</b></p></div>
          <div class="pain-row"><div class="pain-chk" aria-hidden="true"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div><p>Tu te demandes pourquoi certaines personnes semblent <b>ma&#238;triser des dimensions de la vie</b> que tu n&#8217;arrives pas &#224; saisir.</p></div>
          <div class="pain-row"><div class="pain-chk" aria-hidden="true"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div><p>Tu veux comprendre <b>les lois profondes</b> qui r&#233;gissent l&#8217;esprit, le corps et les &#233;v&#233;nements de ta vie.</p></div>
          <div class="pain-row"><div class="pain-chk" aria-hidden="true"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div><p>Tu as essay&#233; des livres, des vid&#233;os, des formations &#8212; mais rien ne <b>va assez loin.</b></p></div>
        </div>
      </div>
      <div data-r data-d="2">
        <div class="sol-box">
          <h3 class="sol-h">EtherikMind apporte ce que tu cherches &#8212; <em>enfin.</em></h3>
          <div class="sol-list">
            <div class="sol-item"><div class="sol-n" aria-hidden="true">I</div><p>Des v&#233;rit&#233;s &#233;sot&#233;riques profondes, rendues <b>claires et accessibles</b> &#8212; sans jargon.</p></div>
            <div class="sol-item"><div class="sol-n" aria-hidden="true">II</div><p>Les <b>lois invisibles</b> qui structurent ta r&#233;alit&#233;, tes relations et ton potentiel int&#233;rieur.</p></div>
            <div class="sol-item"><div class="sol-n" aria-hidden="true">III</div><p>L&#8217;<b>intelligence cach&#233;e du corps</b> &#8212; nutrition, je&#251;ne, plantes &#8212; pour une vitalit&#233; r&#233;elle.</p></div>
            <div class="sol-item"><div class="sol-n" aria-hidden="true">IV</div><p>Un savoir de <b>transformation</b>, pas de divertissement. Des guides qui changent ta fa&#231;on de voir.</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ PRODUIT VEDETTE ══════ -->
<section class="feat" id="pack" aria-label="Pack complet — produit vedette">
  <div class="feat-wrap">
    <div class="feat-vis" data-r>
      <div class="feat-vis-geo" aria-hidden="true">
        <!-- Sri Yantra -->
        <svg width="380" height="380" viewBox="0 0 380 380" fill="none">
          <circle cx="190" cy="190" r="178" stroke="#C07818" stroke-width="0.8"/>
          <polygon points="190,12 368,301 12,301"   fill="none" stroke="#C07818" stroke-width="0.5"/>
          <polygon points="190,60 322,280 58,280"   fill="none" stroke="#C07818" stroke-width="0.45"/>
          <polygon points="190,102 296,264 84,264"  fill="none" stroke="#C07818" stroke-width="0.4"/>
          <polygon points="190,138 274,250 106,250" fill="none" stroke="#C07818" stroke-width="0.35"/>
          <polygon points="190,368 12,79 368,79"    fill="none" stroke="#C07818" stroke-width="0.5"/>
          <polygon points="190,320 58,100 322,100"  fill="none" stroke="#C07818" stroke-width="0.45"/>
          <polygon points="190,278 84,116 296,116"  fill="none" stroke="#C07818" stroke-width="0.4"/>
          <polygon points="190,242 106,130 274,130" fill="none" stroke="#C07818" stroke-width="0.35"/>
          <circle cx="190" cy="190" r="50" fill="none" stroke="#C07818" stroke-width="0.6"/>
          <circle cx="190" cy="190" r="22" fill="none" stroke="#C07818" stroke-width="0.5"/>
          <circle cx="190" cy="190" r="5"  fill="#C07818" opacity="0.7"/>
        </svg>
      </div>
      <div class="book3d" id="book3d" role="img" aria-label="Pack Complet — Le Livre du Savoir Volumes I &amp; II">
        <div class="book-price-badge"><b>&#8364;31</b><small>&#8722;37&#37;</small></div>
        <div class="book-body">
          <div class="book-spine" aria-hidden="true"></div>
          <p class="book-label">Vol.&#8239;I &amp; II &#183; &#201;dition compl&#232;te</p>
          <svg class="book-sym" width="56" height="56" viewBox="0 0 56 56" fill="none" aria-hidden="true">
            <circle cx="28" cy="28" r="26" stroke="#CC9940" stroke-width="0.6" opacity="0.5"/>
            <circle cx="28" cy="28" r="9"  stroke="#CC9940" stroke-width="0.7" fill="none" opacity="0.9"/>
            <circle cx="28" cy="19" r="9"  stroke="#CC9940" stroke-width="0.5" fill="none" opacity="0.65"/>
            <circle cx="35.8" cy="23.5" r="9" stroke="#CC9940" stroke-width="0.5" fill="none" opacity="0.65"/>
            <circle cx="35.8" cy="32.5" r="9" stroke="#CC9940" stroke-width="0.5" fill="none" opacity="0.65"/>
            <circle cx="28" cy="37"  r="9"  stroke="#CC9940" stroke-width="0.5" fill="none" opacity="0.65"/>
            <circle cx="20.2" cy="32.5" r="9" stroke="#CC9940" stroke-width="0.5" fill="none" opacity="0.65"/>
            <circle cx="20.2" cy="23.5" r="9" stroke="#CC9940" stroke-width="0.5" fill="none" opacity="0.65"/>
            <polygon points="28,18 36,32 20,32" fill="none" stroke="#CC9940" stroke-width="0.55" opacity="0.55"/>
            <polygon points="28,38 20,24 36,24" fill="none" stroke="#CC9940" stroke-width="0.55" opacity="0.55"/>
            <circle cx="28" cy="28" r="2.5" fill="#CC9940" opacity="0.9"/>
          </svg>
          <h3 class="book-tit">Le Livre<br>du Savoir</h3>
          <div class="book-rule" aria-hidden="true"></div>
          <p class="book-sub">337 pages &#183; PDF Fran&#231;ais</p>
        </div>
        <div class="book-shadow" aria-hidden="true"></div>
      </div>
    </div>

    <div class="feat-content" data-r data-d="2">
      <div class="feat-badge">
        <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        &#43;1&#8239;200 exemplaires &#183; Note 4,9/5 &#183; &#201;conomisez &#8364;18
      </div>
      <h2 class="feat-h">Le Livre du Savoir</h2>
      <p class="feat-sub">Pack Complet &#8212; Volumes I &amp; II</p>
      <p class="feat-desc">337 pages d&#8217;exploration totale des lois cach&#233;es de l&#8217;esprit, de l&#8217;&#226;me et de l&#8217;univers. L&#8217;int&#233;grale EtherikMind pour une transformation profonde et durable. Ce n&#8217;est pas un livre de plus &#8212; c&#8217;est une exp&#233;rience qui change ta vision du monde.</p>
      <ul class="bens" aria-label="Bénéfices du pack">
        <li><div class="ben-mark" aria-hidden="true"></div><span>Les v&#233;rit&#233;s &#233;sot&#233;riques et les lois invisibles qui structurent ta r&#233;alit&#233;</span></li>
        <li><div class="ben-mark" aria-hidden="true"></div><span>Un chemin vers la ma&#238;trise de soi et l&#8217;&#233;veil int&#233;rieur profond</span></li>
        <li><div class="ben-mark" aria-hidden="true"></div><span>Les cl&#233;s pour dissoudre la confusion int&#233;rieure et avancer avec clart&#233;</span></li>
        <li><div class="ben-mark" aria-hidden="true"></div><span>L&#8217;autonomisation personnelle et la transformation mentale durable</span></li>
        <li><div class="ben-mark" aria-hidden="true"></div><span>L&#8217;acc&#232;s &#224; des dimensions de conscience que peu de personnes atteignent</span></li>
      </ul>
      <div class="price-block">
        <div class="price-row">
          <div class="price-main" aria-label="31 euros">&#8364;31</div>
          <div class="price-aside">
            <div class="price-was">&#8364;49 prix conseill&#233;</div>
            <div class="price-save"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>Tu &#233;conomises &#8364;18 &#8212; &#8722;37&#37;</div>
          </div>
        </div>
        <div class="price-note">Prix de lancement &#183; Acc&#232;s illimit&#233; et permanent</div>
      </div>
      <div class="cta-row">
        <a class="btn btn-dark btn-lg" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-ii-design-premium/' ) ); ?>" id="main-cta">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
          <span>Obtenir le pack &#8212; &#8364;31</span>
        </a>
        <a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-design-premium/' ) ); ?>" id="vol1-cta">Volume I &#8212; &#8364;19</a>
      </div>
      <div class="sec-trust">
        <div class="sec-trust-item"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>Paiement s&#233;curis&#233;</div>
        <div class="sec-trust-item"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>Acc&#232;s imm&#233;diat</div>
        <div class="sec-trust-item"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>PDF HD</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ COLLECTION ══════ -->
<section class="s" id="guides" aria-label="Collection EtherikMind">
  <div class="s-in">
    <div class="offer-banner" data-r>
      <div class="offer-left">
        <div class="offer-diamond" aria-hidden="true"></div>
        <div class="offer-txt"><b>Prix de lancement &#8212; offre limit&#233;e</b><br>Pack complet &#224; <b>&#8364;31</b> au lieu de &#8364;49 &#183; Soit <b>&#8722;37&#37;</b> d&#8217;&#233;conomie.</div>
      </div>
      <div class="offer-badge">&#8722;37&#37;</div>
    </div>
    <div data-r>
      <div class="tag">Biblioth&#232;que</div>
      <h2 class="h2">Tous les <em>guides</em></h2>
      <p class="lead">Quatre guides pour transformer ta compr&#233;hension de l&#8217;esprit, du corps et des lois universelles.</p>
    </div>
    <div class="books-grid" role="list">
      <article class="bk" data-r data-d="1" role="listitem">
        <div class="bk-n" aria-hidden="true">01</div>
        <div class="bk-cat">Pack &#183; &#201;dition compl&#232;te</div>
        <h3 class="bk-t">Le Livre du Savoir<br>Pack Complet I &amp; II</h3>
        <p class="bk-d">L&#8217;int&#233;grale. 337 pages de sagesse &#233;sot&#233;rique. La meilleure valeur.</p>
        <div class="bk-foot">
          <div><div class="bk-p">&#8364;31</div><div class="bk-p-was">&#8364;49 prix conseill&#233;</div></div>
          <a class="bk-btn" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-ii-design-premium/' ) ); ?>" aria-label="Voir le Pack Complet"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
        </div>
      </article>
      <article class="bk" data-r data-d="2" role="listitem">
        <div class="bk-n" aria-hidden="true">02</div>
        <div class="bk-cat">Volume I &#183; Fondations</div>
        <h3 class="bk-t">&#201;veil Spirituel &#8212; Volume I<br>Conscience &amp; Sagesse &#201;sot&#233;rique</h3>
        <p class="bk-d">Premier voyage dans les domaines &#233;sot&#233;riques &#8212; conscience et sagesse ancienne.</p>
        <div class="bk-foot">
          <div><div class="bk-p">&#8364;19</div><div class="bk-p-was">&#8364;29 prix conseill&#233;</div></div>
          <a class="bk-btn" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-design-premium/' ) ); ?>" aria-label="Voir le Volume I"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
        </div>
      </article>
      <article class="bk" data-r data-d="3" role="listitem">
        <div class="bk-n" aria-hidden="true">03</div>
        <div class="bk-cat">Volume II &#183; Approfondissement</div>
        <h3 class="bk-t">&#201;veil Spirituel &#8212; Volume II<br>Lois Invisibles &amp; Transformation</h3>
        <p class="bk-d">Lois occultes, dissolution des illusions, acc&#232;s &#224; ton potentiel le plus &#233;lev&#233;.</p>
        <div class="bk-foot">
          <div><div class="bk-p">&#8364;21</div><div class="bk-p-was">&#8364;32 prix conseill&#233;</div></div>
          <a class="bk-btn" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-ii-design-premium/' ) ); ?>" aria-label="Voir le Volume II"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
        </div>
      </article>
    </div>
    <div class="bk-wide" data-r role="listitem" aria-label="Intelligence du Corps Humain">
      <div>
        <div class="bk-cat" style="margin-bottom:8px">Guide &#183; Sant&#233; &amp; Vitalit&#233;</div>
        <h3 class="bk-t" style="font-size:22px;margin-bottom:10px">Intelligence du Corps Humain<br><em style="font-family:var(--serif);font-size:17px;color:var(--e4);font-style:italic">Guide &#201;sot&#233;rique Sant&#233; &amp; Vitalit&#233;</em></h3>
        <p class="bk-d" style="max-width:580px">Aliments, plantes alcalines, je&#251;ne, vision &#8212; les cl&#233;s pour r&#233;g&#233;n&#233;rer l&#8217;organisme en profondeur.</p>
      </div>
      <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;flex-shrink:0">
        <div style="text-align:right"><div class="bk-wide-p">&#8364;15</div><div class="bk-wide-was">&#8364;24 prix conseill&#233;</div></div>
        <a class="btn btn-dark btn-sm" href="<?php echo esc_url( home_url( '/lintelligence-du-corps-humain-design-premium/' ) ); ?>" id="corps-btn">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
          <span>Obtenir ce guide</span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ══════ APERÇU CONTENU ══════ -->
<section class="s s-creme" id="contenu" aria-label="Aperçu du contenu">
  <div class="s-in">
    <div class="prev-wrap">
      <div data-r>
        <div class="tag">Aper&#231;u</div>
        <h2 class="h2">Ce que tu vas <em>d&#233;couvrir</em></h2>
        <p class="lead" style="margin-bottom:0">Un &#233;chantillon des th&#232;mes explor&#233;s &#8212; pour comprendre la profondeur de ce qui t&#8217;attend.</p>
        <div class="chaps">
          <div class="chap"><span class="chap-n">01</span><div class="chap-t"><b>Les lois universelles cach&#233;es</b> &#8212; les principes qui r&#233;gissent toute chose</div><span class="chap-a" aria-hidden="true">&#8594;</span></div>
          <div class="chap"><span class="chap-n">02</span><div class="chap-t"><b>La nature de la conscience</b> &#8212; comprendre qui tu es vraiment</div><span class="chap-a" aria-hidden="true">&#8594;</span></div>
          <div class="chap"><span class="chap-n">03</span><div class="chap-t"><b>Les liens esprit-corps-univers</b> &#8212; une connexion que peu comprennent</div><span class="chap-a" aria-hidden="true">&#8594;</span></div>
          <div class="chap"><span class="chap-n">04</span><div class="chap-t"><b>La ma&#238;trise des &#233;motions et &#233;nergies</b> &#8212; transformer les blocages</div><span class="chap-a" aria-hidden="true">&#8594;</span></div>
          <div class="chap"><span class="chap-n">05</span><div class="chap-t"><b>L&#8217;alimentation &#233;sot&#233;rique</b> &#8212; ce que ton corps sait que tu ignores</div><span class="chap-a" aria-hidden="true">&#8594;</span></div>
          <div class="chap"><span class="chap-n">06</span><div class="chap-t"><b>Le je&#251;ne et la r&#233;g&#233;n&#233;ration</b> &#8212; protocoles de purification profonde</div><span class="chap-a" aria-hidden="true">&#8594;</span></div>
        </div>
      </div>
      <div data-r data-d="2">
        <div class="prev-card">
          <div class="prev-stamp" aria-hidden="true">Extrait</div>
          <p class="prev-pg">&#8212; Le Livre du Savoir, Vol.&#8239;I</p>
          <p class="prev-q">La r&#233;alit&#233; que tu per&#231;ois n&#8217;est que la couche superficielle d&#8217;un syst&#232;me infiniment plus vaste et plus organis&#233;. Comprendre les lois invisibles qui la gouvernent, c&#8217;est commencer &#224; reprendre le contr&#244;le de ta propre existence.</p>
          <div class="prev-fade">
            <a class="prev-cta" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-ii-design-premium/' ) ); ?>">Lire la suite dans le guide &#8594;</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ TÉMOIGNAGES ══════ -->
<section class="s" id="avis" aria-label="Témoignages de lecteurs">
  <div class="s-in">
    <div class="rating-global" data-r aria-label="Note globale : 4,9 sur 5">
      <div style="text-align:center">
        <div class="rating-num">4,9</div>
        <div class="rating-stars" aria-label="5 étoiles">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <div class="rating-sub">Note moyenne &#183; 1&#8239;200&#43; lecteurs</div>
      </div>
      <div class="rating-sep" aria-hidden="true"></div>
      <div class="rating-detail" aria-label="Détail des notes">
        <div class="rbar"><span class="rbar-lbl">5 &#233;toiles</span><div class="rbar-track"><div class="rbar-fill" style="width:88%"></div></div><span style="font-size:11px;color:var(--e5);min-width:32px">88&#37;</span></div>
        <div class="rbar"><span class="rbar-lbl">4 &#233;toiles</span><div class="rbar-track"><div class="rbar-fill" style="width:9%;background:var(--or3)"></div></div><span style="font-size:11px;color:var(--e5);min-width:32px">9&#37;</span></div>
        <div class="rbar"><span class="rbar-lbl">3 &#233;toiles</span><div class="rbar-track"><div class="rbar-fill" style="width:2%;background:var(--e5)"></div></div><span style="font-size:11px;color:var(--e5);min-width:32px">2&#37;</span></div>
        <div class="rbar"><span class="rbar-lbl">1&#8211;2 &#233;toiles</span><div class="rbar-track"><div class="rbar-fill" style="width:1%;background:var(--e5)"></div></div><span style="font-size:11px;color:var(--e5);min-width:32px">1&#37;</span></div>
      </div>
    </div>
    <div class="tag" data-r>T&#233;moignages</div>
    <h2 class="h2" data-r>Ce que disent ceux qui ont <em>franchi le pas</em></h2>
    <p class="lead" data-r>Des personnes comme toi &#8212; qui cherchaient quelque chose de plus profond.</p>
    <div class="testi-wrap">
      <div class="tcard" data-r data-d="1"><div class="tcard-stars" aria-label="5 étoiles">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="tcard-txt">&#171;&#8239;Je cherchais depuis des ann&#233;es quelque chose qui aille vraiment en profondeur. EtherikMind est la premi&#232;re ressource qui a r&#233;pondu &#224; des questions que je n&#8217;arrivais m&#234;me pas &#224; formuler clairement.&#8239;&#187;</p><div class="tcard-auth"><div class="tcard-av" aria-hidden="true">ML</div><div><div class="tcard-name">Marie L.</div><div class="tcard-role">Pack Complet I &amp; II</div></div><div class="tcard-ok" aria-label="Achat vérifié"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>V&#233;rifi&#233;</div></div></div>
      <div class="tcard" data-r data-d="2"><div class="tcard-stars" aria-label="5 étoiles">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="tcard-txt">&#171;&#8239;L&#8217;Intelligence du Corps Humain a transform&#233; ma relation &#224; la sant&#233;. Des informations pr&#233;cises, claires et imm&#233;diatement applicables &#8212; introuvables dans les livres classiques.&#8239;&#187;</p><div class="tcard-auth"><div class="tcard-av" aria-hidden="true">TK</div><div><div class="tcard-name">Thomas K.</div><div class="tcard-role">Intelligence du Corps Humain</div></div><div class="tcard-ok" aria-label="Achat vérifié"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>V&#233;rifi&#233;</div></div></div>
      <div class="tcard" data-r data-d="3"><div class="tcard-stars" aria-label="5 étoiles">&#9733;&#9733;&#9733;&#9733;&#9733;</div><p class="tcard-txt">&#171;&#8239;J&#8217;ai relu plusieurs chapitres plusieurs fois &#8212; signe d&#8217;un contenu dense et pr&#233;cieux. Le pack vaut chaque centime. C&#8217;est un investissement dans ta compr&#233;hension du monde.&#8239;&#187;</p><div class="tcard-auth"><div class="tcard-av" aria-hidden="true">SA</div><div><div class="tcard-name">Sofia A.</div><div class="tcard-role">Pack Complet I &amp; II</div></div><div class="tcard-ok" aria-label="Achat vérifié"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>V&#233;rifi&#233;</div></div></div>
    </div>
  </div>
</section>

<!-- ══════ À PROPOS ══════ -->
<section class="s s-sand" id="propos" aria-label="À propos d'EtherikMind">
  <div class="s-in">
    <div class="about-wrap">
      <div class="about-sticky" data-r>
        <!-- Arbre de Vie kabbalistique -->
        <svg class="about-geo" viewBox="0 0 440 520" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Arbre de Vie — géométrie sacrée EtherikMind">
          <circle cx="220" cy="260" r="210" stroke="#C07818" stroke-width="0.5" opacity="0.1"/>
          <circle cx="220" cy="260" r="168" stroke="#C07818" stroke-width="0.4" opacity="0.08" stroke-dasharray="3 4"/>
          <circle cx="220" cy="50"  r="22" stroke="#C07818" stroke-width="0.8" fill="none" opacity="0.5"/>
          <circle cx="320" cy="110" r="18" stroke="#C07818" stroke-width="0.7" fill="none" opacity="0.45"/>
          <circle cx="120" cy="110" r="18" stroke="#C07818" stroke-width="0.7" fill="none" opacity="0.45"/>
          <circle cx="320" cy="210" r="18" stroke="#C07818" stroke-width="0.65" fill="none" opacity="0.4"/>
          <circle cx="120" cy="210" r="18" stroke="#C07818" stroke-width="0.65" fill="none" opacity="0.4"/>
          <circle cx="220" cy="260" r="22" stroke="#C07818" stroke-width="0.8" fill="none" opacity="0.5"/>
          <circle cx="320" cy="320" r="18" stroke="#C07818" stroke-width="0.65" fill="none" opacity="0.4"/>
          <circle cx="120" cy="320" r="18" stroke="#C07818" stroke-width="0.65" fill="none" opacity="0.4"/>
          <circle cx="220" cy="380" r="20" stroke="#C07818" stroke-width="0.7" fill="none" opacity="0.45"/>
          <circle cx="220" cy="470" r="22" stroke="#C07818" stroke-width="0.8" fill="none" opacity="0.5"/>
          <line x1="220" y1="72"  x2="220" y2="238" stroke="#C07818" stroke-width="0.5" opacity="0.25"/>
          <line x1="220" y1="282" x2="220" y2="360" stroke="#C07818" stroke-width="0.5" opacity="0.25"/>
          <line x1="220" y1="400" x2="220" y2="448" stroke="#C07818" stroke-width="0.5" opacity="0.25"/>
          <line x1="320" y1="128" x2="320" y2="192" stroke="#C07818" stroke-width="0.4" opacity="0.2"/>
          <line x1="320" y1="228" x2="320" y2="302" stroke="#C07818" stroke-width="0.4" opacity="0.2"/>
          <line x1="120" y1="128" x2="120" y2="192" stroke="#C07818" stroke-width="0.4" opacity="0.2"/>
          <line x1="120" y1="228" x2="120" y2="302" stroke="#C07818" stroke-width="0.4" opacity="0.2"/>
          <line x1="138" y1="110" x2="302" y2="110" stroke="#C07818" stroke-width="0.4" opacity="0.18"/>
          <line x1="138" y1="210" x2="302" y2="210" stroke="#C07818" stroke-width="0.4" opacity="0.18"/>
          <line x1="138" y1="320" x2="302" y2="320" stroke="#C07818" stroke-width="0.4" opacity="0.18"/>
          <line x1="220" y1="72"  x2="302" y2="110" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="220" y1="72"  x2="138" y2="110" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="302" y1="110" x2="302" y2="210" stroke="#C07818" stroke-width="0.35" opacity="0.14"/>
          <line x1="138" y1="110" x2="138" y2="210" stroke="#C07818" stroke-width="0.35" opacity="0.14"/>
          <line x1="302" y1="210" x2="220" y2="238" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="138" y1="210" x2="220" y2="238" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="220" y1="282" x2="302" y2="302" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="220" y1="282" x2="138" y2="302" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="302" y1="302" x2="220" y2="360" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="138" y1="302" x2="220" y2="360" stroke="#C07818" stroke-width="0.35" opacity="0.16"/>
          <line x1="302" y1="320" x2="220" y2="448" stroke="#C07818" stroke-width="0.3" opacity="0.12"/>
          <line x1="138" y1="320" x2="220" y2="448" stroke="#C07818" stroke-width="0.3" opacity="0.12"/>
          <circle cx="220" cy="50"  r="3.5" fill="#C07818" opacity="0.5"/>
          <circle cx="320" cy="110" r="3"   fill="#C07818" opacity="0.45"/>
          <circle cx="120" cy="110" r="3"   fill="#C07818" opacity="0.45"/>
          <circle cx="320" cy="210" r="3"   fill="#C07818" opacity="0.4"/>
          <circle cx="120" cy="210" r="3"   fill="#C07818" opacity="0.4"/>
          <circle cx="220" cy="260" r="4"   fill="#C07818" opacity="0.6"/>
          <circle cx="320" cy="320" r="3"   fill="#C07818" opacity="0.4"/>
          <circle cx="120" cy="320" r="3"   fill="#C07818" opacity="0.4"/>
          <circle cx="220" cy="380" r="3.5" fill="#C07818" opacity="0.45"/>
          <circle cx="220" cy="470" r="3.5" fill="#C07818" opacity="0.5"/>
        </svg>
        <div class="stats-grid" role="list">
          <div class="stat" role="listitem"><div class="stat-n">4<em>+</em></div><div class="stat-l">Guides PDF</div></div>
          <div class="stat" role="listitem"><div class="stat-n">337<em>+</em></div><div class="stat-l">Pages de savoir</div></div>
          <div class="stat" role="listitem"><div class="stat-n">1&#8239;200<em>+</em></div><div class="stat-l">Lecteurs</div></div>
          <div class="stat" role="listitem"><div class="stat-n">4,9<em>/5</em></div><div class="stat-l">Note moyenne</div></div>
        </div>
      </div>
      <div data-r data-d="2">
        <div class="tag">Notre philosophie</div>
        <h2 class="h2">EtherikMind</h2>
        <p class="about-p">EtherikMind est n&#233; d&#8217;un constat simple&#8239;: <b>les connaissances profondes sur l&#8217;esprit, le corps et les lois invisibles existent</b> &#8212; mais elles sont &#233;parpill&#233;es, obscurcies ou noy&#233;es dans des contenus superficiels.</p>
        <p class="about-p">Chaque guide EtherikMind est le fruit d&#8217;une recherche sinc&#232;re et rigoureuse. Pas pour divertir. Pour transformer. <b>Pour ceux qui cherchent vraiment</b> &#8212; qui sentent qu&#8217;il existe un niveau de compr&#233;hension que la plupart des gens n&#8217;atteignent jamais.</p>
        <div class="about-blk">&#171;&#8239;Il n&#8217;y a pas de connaissance inutile pour celui qui sait chercher &#8212; seulement des v&#233;rit&#233;s non encore d&#233;couvertes.&#8239;&#187;</div>
        <p class="about-p">Ces guides sont une invitation &#224; regarder plus loin que ce que le monde ordinaire montre &#8212; comprendre les m&#233;canismes profonds de l&#8217;existence, retrouver une sant&#233; r&#233;elle, et acc&#233;der &#224; une conscience &#233;largie.</p>
        <div class="guarantee">
          <div class="guarantee-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#247A50" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
          </div>
          <div class="guarantee-txt">
            <h4>Satisfaction garantie</h4>
            <p>Si tu n&#8217;es pas satisfait de ton achat, contacte-nous dans les 30 jours et nous trouverons une solution. Ta confiance est notre priorit&#233;.</p>
          </div>
        </div>
        <div class="about-sig">EtherikMind</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════ NEWSLETTER ══════ -->
<section class="newsletter" aria-label="S'inscrire à la newsletter">
  <div class="newsletter-in" data-r>
    <div class="tag tag-light" style="justify-content:center;margin-bottom:20px">Restez inform&#233;</div>
    <h2 class="h2 h2-light" style="margin-bottom:16px">Reste dans l&#8217;<em>&#233;veil</em></h2>
    <p class="lead lead-light" style="margin:0 auto 44px">Re&#231;ois en avant-premi&#232;re nos nouvelles publications, r&#233;flexions &#233;sot&#233;riques et acc&#232;s exclusifs avant tout le monde.</p>
    <form class="nl-form" id="nl-form" novalidate aria-label="Formulaire d'inscription newsletter">
      <input class="nl-input" type="email" id="nl-email" placeholder="Ton adresse email" required autocomplete="email" aria-label="Adresse email">
      <button type="submit" class="nl-btn">S&#8217;inscrire</button>
    </form>
    <p class="nl-note">Aucun spam &#183; D&#233;sinscription en 1 clic &#183; 100&#37; gratuit</p>
    <div class="nl-perks">
      <div class="nl-perk"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>Publications en avant-premi&#232;re</div>
      <div class="nl-perk"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>Offres exclusives abonn&#233;s</div>
      <div class="nl-perk"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>Extraits &amp; contenus in&#233;dits</div>
    </div>
  </div>
</section>

<!-- ══════ URGENCE CTA ══════ -->
<section class="urgence" aria-label="Invitation à l'action">
  <div class="urgence-in">
    <div data-r>
      <h2 class="h2 h2-light" style="margin-bottom:16px">Pr&#234;t &#224; franchir le pas&#8239;?<br><b>Commence maintenant.</b></h2>
      <p class="lead lead-light" style="margin-bottom:0">T&#233;l&#233;chargement imm&#233;diat. Acc&#232;s illimit&#233; et permanent. Paiement 100&#37; s&#233;curis&#233;. Tes guides t&#8217;appartiennent pour toujours sur tous tes appareils.</p>
    </div>
    <div data-r data-d="2" style="display:flex;flex-direction:column;align-items:center;gap:14px;flex-shrink:0">
      <a class="btn btn-or btn-lg" href="<?php echo esc_url( home_url( '/le-livre-du-savoir-i-ii-design-premium/' ) ); ?>" id="urgence-cta">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
        <span>Obtenir le pack &#8212; &#8364;31</span>
      </a>
      <div class="urgence-note">Prix de lancement &#183; Acc&#232;s illimit&#233; et permanent</div>
    </div>
  </div>
</section>

<!-- ══════ FAQ ══════ -->
<section class="s" id="faq" itemscope itemtype="https://schema.org/FAQPage" aria-label="Questions fréquentes">
  <div class="s-in">
    <div class="faq-wrap">
      <div data-r><div class="tag">FAQ</div><h2 class="h2" style="margin-bottom:56px">Tout ce que tu dois <em>savoir</em></h2></div>
      <div class="faq-item" data-r itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"><button class="faq-btn" onclick="faqToggle(this)" aria-expanded="false"><span itemprop="name">Comment recevoir mes guides apr&#232;s l&#8217;achat&#8239;?</span><div class="faq-ico" aria-hidden="true">+</div></button><div class="faq-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"><p itemprop="text">Imm&#233;diatement apr&#232;s le paiement, tu re&#231;ois un email avec ton lien de t&#233;l&#233;chargement. Tes guides PDF sont accessibles instantan&#233;ment et disponibles pour toujours dans ta biblioth&#232;que personnelle.</p></div></div>
      <div class="faq-item" data-r data-d="1" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"><button class="faq-btn" onclick="faqToggle(this)" aria-expanded="false"><span itemprop="name">Sur quels appareils puis-je lire les guides&#8239;?</span><div class="faq-ico" aria-hidden="true">+</div></button><div class="faq-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"><p itemprop="text">Les guides sont en PDF haute r&#233;solution, compatibles avec tous les appareils&#8239;: ordinateur, tablette, smartphone et liseuses. Une fois t&#233;l&#233;charg&#233;s, ils fonctionnent sans connexion internet.</p></div></div>
      <div class="faq-item" data-r data-d="2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"><button class="faq-btn" onclick="faqToggle(this)" aria-expanded="false"><span itemprop="name">Pourquoi choisir le pack plut&#244;t que les volumes s&#233;par&#233;s&#8239;?</span><div class="faq-ico" aria-hidden="true">+</div></button><div class="faq-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"><p itemprop="text">Le Pack &#224; &#8364;31 contient les deux volumes (&#8364;19&#160;+&#160;&#8364;21&#160;=&#160;&#8364;40 &#224; l&#8217;achat s&#233;par&#233;). Tu acc&#232;des &#224; l&#8217;int&#233;grale pour &#8364;9 de moins, et les deux volumes se compl&#232;tent profond&#233;ment.</p></div></div>
      <div class="faq-item" data-r data-d="3" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"><button class="faq-btn" onclick="faqToggle(this)" aria-expanded="false"><span itemprop="name">Ces guides sont-ils faits pour moi si je d&#233;bute&#8239;?</span><div class="faq-ico" aria-hidden="true">+</div></button><div class="faq-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"><p itemprop="text">Oui. Aucune connaissance pr&#233;alable n&#8217;est requise. Les guides sont r&#233;dig&#233;s en fran&#231;ais avec une progression naturelle &#8212; m&#234;me si tu d&#233;couvres ce domaine pour la premi&#232;re fois.</p></div></div>
      <div class="faq-item" data-r itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"><button class="faq-btn" onclick="faqToggle(this)" aria-expanded="false"><span itemprop="name">Le paiement est-il s&#233;curis&#233;&#8239;?</span><div class="faq-ico" aria-hidden="true">+</div></button><div class="faq-body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"><p itemprop="text">Totalement. Les paiements sont trait&#233;s par Stripe et PayPal &#8212; les standards mondiaux de s&#233;curit&#233;. Aucune information bancaire n&#8217;est stock&#233;e. La transaction est chiffr&#233;e et 100&#37; s&#233;curis&#233;e.</p></div></div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
