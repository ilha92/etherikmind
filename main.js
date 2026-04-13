/* ════════════════════════════════════════════════════
   ETHERIK MIND — main.js v2.0
   Interactions, animations, conversions
   Production-ready — WordPress/WooCommerce
════════════════════════════════════════════════════ */
(function () {
  "use strict";

  /* ════════════════════════════════════════════════
     HEADER — Hauteur dynamique → CSS var + overlay
  ════════════════════════════════════════════════ */
  var header = document.getElementById("site-header");
  var overlay = document.getElementById("nav-overlay");

  function setHeaderH() {
    if (!header || !overlay) return;
    var h = header.offsetHeight;
    document.documentElement.style.setProperty("--header-h", h + "px");
    overlay.style.top = h + "px";
  }
  setHeaderH();
  window.addEventListener("resize", setHeaderH, { passive: true });

  /* ════════════════════════════════════════════════
     HEADER SCROLL STATE
  ════════════════════════════════════════════════ */
  function syncHeader() {
    if (!header) return;
    header.classList.toggle("scrolled", window.scrollY > 10);
  }
  window.addEventListener("scroll", syncHeader, { passive: true });
  syncHeader();

  /* ════════════════════════════════════════════════
     HAMBURGER MOBILE
  ════════════════════════════════════════════════ */
  var ham = document.getElementById("nav-ham");

  function closeMenu() {
    if (!overlay || !ham) return;
    overlay.classList.remove("is-open");
    ham.classList.remove("is-open");
    ham.setAttribute("aria-expanded", "false");
    overlay.setAttribute("aria-hidden", "true");
  }

  if (ham && overlay) {
    ham.addEventListener("click", function () {
      var open = overlay.classList.toggle("is-open");
      ham.classList.toggle("is-open", open);
      ham.setAttribute("aria-expanded", String(open));
      overlay.setAttribute("aria-hidden", String(!open));
      overlay.style.top = header.offsetHeight + "px";
    });

    overlay.querySelectorAll("a, .nm-cta").forEach(function (el) {
      el.addEventListener("click", closeMenu);
    });
  }

  /* ════════════════════════════════════════════════
     SCROLL REVEAL
  ════════════════════════════════════════════════ */
  var ro = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add("in");
          ro.unobserve(e.target);
        }
      });
    },
    { threshold: 0.07, rootMargin: "0px 0px -36px 0px" }
  );

  document.querySelectorAll("[data-r]").forEach(function (el) {
    ro.observe(el);
  });

  /* ════════════════════════════════════════════════
     PROGRESS BAR DE LECTURE
  ════════════════════════════════════════════════ */
  var pbar = document.getElementById("pbar");
  if (pbar) {
    window.addEventListener(
      "scroll",
      function () {
        var d = document.documentElement;
        var pct = (window.scrollY / (d.scrollHeight - d.clientHeight)) * 100;
        pbar.style.width = Math.min(100, pct).toFixed(1) + "%";
      },
      { passive: true }
    );
  }

  /* ════════════════════════════════════════════════
     FAQ ACCORDION
  ════════════════════════════════════════════════ */
  window.faqToggle = function (btn) {
    var item = btn.closest(".faq-item");
    var open = item.classList.contains("open");
    document.querySelectorAll(".faq-item.open").forEach(function (i) {
      i.classList.remove("open");
      i.querySelector(".faq-btn").setAttribute("aria-expanded", "false");
    });
    if (!open) {
      item.classList.add("open");
      btn.setAttribute("aria-expanded", "true");
    }
  };

  /* ════════════════════════════════════════════════
     LIVRE 3D — Parallax mousemove (RAF throttled)
  ════════════════════════════════════════════════ */
  var book = document.getElementById("book3d");
  if (book) {
    var ticking = false;
    document.addEventListener(
      "mousemove",
      function (e) {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () {
          var r = book.getBoundingClientRect();
          var dx = (e.clientX - (r.left + r.width / 2)) / window.innerWidth;
          var dy = (e.clientY - (r.top + r.height / 2)) / window.innerHeight;
          book.style.transform =
            "perspective(1400px) rotateY(" +
            (-16 + dx * 14) +
            "deg) rotateX(" +
            (3 - dy * 6) +
            "deg)";
          ticking = false;
        });
      },
      { passive: true }
    );

    book.addEventListener("mouseleave", function () {
      book.style.transform =
        "perspective(1400px) rotateY(-16deg) rotateX(3deg)";
    });
  }

  /* ════════════════════════════════════════════════
     COUNTDOWN
  ════════════════════════════════════════════════ */
  var end = Date.now() + (23 * 3600 + 47 * 60 + 12) * 1000;

  function tick() {
    var diff = Math.max(0, end - Date.now());
    var h = Math.floor(diff / 3600000);
    var m = Math.floor((diff % 3600000) / 60000);
    var s = Math.floor((diff % 60000) / 1000);
    var hEl = document.getElementById("cdH");
    var mEl = document.getElementById("cdM");
    var sEl = document.getElementById("cdS");
    if (hEl) hEl.textContent = String(h).padStart(2, "0");
    if (mEl) mEl.textContent = String(m).padStart(2, "0");
    if (sEl) sEl.textContent = String(s).padStart(2, "0");
  }
  tick();
  setInterval(tick, 1000);

  /* ════════════════════════════════════════════════
     SMOOTH SCROLL — Pour les ancres #
  ════════════════════════════════════════════════ */
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener("click", function (e) {
      var id = this.getAttribute("href");
      if (!id || id === "#") return;
      var target = document.querySelector(id);
      if (target) {
        e.preventDefault();
        var offset = header ? header.offsetHeight + 8 : 100;
        window.scrollTo({
          top: target.getBoundingClientRect().top + window.scrollY - offset,
          behavior: "smooth",
        });
        closeMenu();
      }
    });
  });

  /* ════════════════════════════════════════════════
     STICKY MOBILE CTA — apparaît quand le hero sort
  ════════════════════════════════════════════════ */
  var stickyCta = document.getElementById("sticky-cta");
  var heroEl = document.querySelector(".hero");
  if (stickyCta && heroEl) {
    var sio = new IntersectionObserver(
      function (entries) {
        stickyCta.classList.toggle("visible", !entries[0].isIntersecting);
      },
      { threshold: 0.1 }
    );
    sio.observe(heroEl);
  }

  /* ════════════════════════════════════════════════
     PANIER — Cart Drawer
  ════════════════════════════════════════════════ */
  var cartToggle = document.getElementById("cart-toggle");
  var cartClose = document.getElementById("cart-close");
  var cartDrawer = document.getElementById("cart-drawer");
  var cartOverlay = document.getElementById("cart-overlay");

  function openDrawer() {
    if (!cartDrawer) return;
    cartDrawer.classList.add("open");
    cartDrawer.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  }

  function closeDrawer() {
    if (!cartDrawer) return;
    cartDrawer.classList.remove("open");
    cartDrawer.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
  }

  if (cartToggle) {
    cartToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      openDrawer();
    });
  }

  if (cartClose) {
    cartClose.addEventListener("click", closeDrawer);
  }

  if (cartOverlay) {
    cartOverlay.addEventListener("click", closeDrawer);
  }

  /* Animation fly-to-cart pour WooCommerce */
  if (cartToggle && cartDrawer) {
    document.body.addEventListener("click", function (e) {
      var btn = e.target.closest(".add_to_cart_button");
      if (!btn) return;

      var product = btn.closest(".product");
      if (!product) return;

      var img = product.querySelector("img");
      if (!img) return;

      var imgRect = img.getBoundingClientRect();
      var cartRect = cartToggle.getBoundingClientRect();

      var flyImg = img.cloneNode(true);
      flyImg.classList.add("cart-fly-image");
      flyImg.style.left = imgRect.left + "px";
      flyImg.style.top = imgRect.top + "px";
      document.body.appendChild(flyImg);

      var deltaX =
        cartRect.left + cartRect.width / 2 - (imgRect.left + imgRect.width / 2);
      var deltaY =
        cartRect.top + cartRect.height / 2 - (imgRect.top + imgRect.height / 2);
      flyImg.style.setProperty("--x", deltaX + "px");
      flyImg.style.setProperty("--y", deltaY + "px");

      requestAnimationFrame(function () {
        flyImg.classList.add("fly");
      });

      flyImg.addEventListener("transitionend", function () {
        flyImg.remove();
      });

      openDrawer();
    });
  }

  /* ════════════════════════════════════════════════
     NOTIFICATION PREUVE SOCIALE
  ════════════════════════════════════════════════ */
  var snNotif = document.getElementById("sn-notif");
  var snClose = document.getElementById("sn-close");
  var snAv = document.getElementById("sn-av");
  var snTxt = document.getElementById("sn-txt");
  var snTime = document.getElementById("sn-time");

  if (snNotif) {
    var buyers = [
      { av: "MA", txt: "<b>Marie A.</b> vient d\u2019acqu\u00e9rir<br>le Pack Complet", time: "il y a 2 min" },
      { av: "TK", txt: "<b>Thomas K.</b> vient d\u2019acqu\u00e9rir<br>l\u2019Intelligence du Corps", time: "il y a 5 min" },
      { av: "SB", txt: "<b>Sofia B.</b> vient d\u2019acqu\u00e9rir<br>le Volume I", time: "il y a 9 min" },
      { av: "LM", txt: "<b>Lucas M.</b> vient d\u2019acqu\u00e9rir<br>le Pack Complet", time: "il y a 13 min" },
    ];
    var bi = 0;

    function showNotif() {
      var b = buyers[bi % buyers.length];
      bi++;
      snAv.textContent = b.av;
      snTxt.innerHTML = b.txt;
      snTime.textContent = b.time;
      snNotif.classList.add("show");
      setTimeout(function () {
        snNotif.classList.remove("show");
      }, 5000);
    }

    setTimeout(function () {
      showNotif();
      setInterval(showNotif, 18000);
    }, 8000);

    if (snClose) {
      snClose.addEventListener("click", function () {
        snNotif.classList.remove("show");
      });
    }
  }

  /* ════════════════════════════════════════════════
     NEWSLETTER
  ════════════════════════════════════════════════ */
  var nlForm = document.getElementById("nl-form");
  if (nlForm) {
    nlForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var btn = this.querySelector(".nl-btn");
      var inp = this.querySelector(".nl-input");
      btn.textContent = "Inscrit \u2714";
      btn.style.background = "#247A50";
      inp.value = "";
      inp.placeholder = "Merci \u2014 v\u00e9rifie ta bo\u00eete mail.";
      setTimeout(function () {
        btn.textContent = "S\u2019inscrire";
        btn.style.background = "";
        inp.placeholder = "Ton adresse email";
      }, 4000);
    });
  }
})();

/* ════════════════════════════════════════════════
   WOOCOMMERCE — jQuery integrations
   (Séparé de l'IIFE car jQuery peut charger après)
════════════════════════════════════════════════ */
jQuery(function ($) {
  /* Suppression produit dans le mini-cart */
  $(document).on("click", ".woocommerce-mini-cart-item .remove", function (e) {
    e.preventDefault();
    var $btn = $(this);
    if ($btn.hasClass("loading")) return;
    $btn.addClass("loading");

    $.ajax({
      type: "GET",
      url: $btn.attr("href"),
      success: function () {
        $(document.body).trigger("wc_fragment_refresh");
      },
      error: function () {
        console.error("Erreur suppression produit");
      },
      complete: function () {
        $btn.removeClass("loading");
      },
    });
  });

  /* Badge count update via WC fragments */
  $(document.body).on("wc_fragments_refreshed wc_fragments_loaded", function () {
    var $badge = $(".cart-count");
    var count = parseInt($badge.text(), 10) || 0;
    if (count > 0) {
      $badge.show();
    } else {
      $badge.hide();
    }
  });
});
