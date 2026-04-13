<?php
/**
 * EtherikMind — functions.php
 * Version 2.0 — Production-ready
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ─────────────────────────────────────────────
   1. SETUP THÈME
───────────────────────────────────────────── */
function etherikmind_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'woocommerce' );

    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ] );

    register_nav_menus( [
        'primary' => __( 'Menu principal', 'etherikmind' ),
        'footer'  => __( 'Menu footer', 'etherikmind' ),
    ] );
}
add_action( 'after_setup_theme', 'etherikmind_setup' );


/* ─────────────────────────────────────────────
   2. SCRIPTS & STYLES
───────────────────────────────────────────── */
function etherikmind_enqueue() {

    // Fonts
    wp_enqueue_style(
        'etherikmind-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Outfit:wght@200;300;400;500;600&display=swap',
        [],
        null
    );

    // CSS principal
    wp_enqueue_style(
        'etherikmind-style',
        get_stylesheet_uri(),
        [ 'etherikmind-fonts' ],
        '2.0.0'
    );

    // JS principal — jQuery en dépendance
    wp_enqueue_script(
        'etherikmind-main',
        get_template_directory_uri() . '/main.js',
        [ 'jquery' ],
        '2.0.0',
        true
    );

    // WooCommerce cart fragments (AJAX panier)
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_script( 'wc-cart-fragments' );
    }
}
add_action( 'wp_enqueue_scripts', 'etherikmind_enqueue', 100 );


/* ─────────────────────────────────────────────
   3. SUPPRIME STYLES WOOCOMMERCE PAR DÉFAUT
      (le CSS du thème gère tout)
───────────────────────────────────────────── */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );


/* ─────────────────────────────────────────────
   4. AJAX PANIER — Fragments
───────────────────────────────────────────── */
add_filter( 'woocommerce_return_to_shop_redirect', 'st_custom_return_to_shop_link' );
function st_custom_return_to_shop_link() {
    return 'https://etherikmind.com/boutique/';
}
add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {

    // Mini-cart (drawer content)
    ob_start();
    ?>
    <div class="cart-drawer-content">
        <?php woocommerce_mini_cart(); ?>
    </div>
    <?php
    $fragments['div.cart-drawer-content'] = ob_get_clean();

    // Badge panier (navbar desktop + mobile)
    $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

    ob_start();
    if ( $count > 0 ) : ?>
        <span class="cart-count"><?php echo esc_html( $count ); ?></span>
    <?php else : ?>
        <span class="cart-count" style="display:none"></span>
    <?php endif;
    $fragments['.cart-count'] = ob_get_clean();

    // Total (footer drawer)
    ob_start();
    ?>
    <strong class="cart-total">
        <?php echo WC()->cart ? WC()->cart->get_total() : '0,00&nbsp;€'; ?>
    </strong>
    <?php
    $fragments['.cart-total'] = ob_get_clean();

    return $fragments;
});


/* ─────────────────────────────────────────────
   5. SUPPRIME BOUTONS MINI CART DEFAULT
───────────────────────────────────────────── */
add_action( 'init', function() {
    remove_action(
        'woocommerce_widget_shopping_cart_buttons',
        'woocommerce_widget_shopping_cart_button_view_cart',
        10
    );
    remove_action(
        'woocommerce_widget_shopping_cart_buttons',
        'woocommerce_widget_shopping_cart_proceed_to_checkout',
        20
    );
});


/* ─────────────────────────────────────────────
   6. NETTOYAGE WORDPRESS
───────────────────────────────────────────── */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );


/* ─────────────────────────────────────────────
   7. OPTIMISATION FONTS (PRECONNECT)
───────────────────────────────────────────── */
function etherikmind_preconnect( $output, $handle ) {
    if ( 'etherikmind-fonts' === $handle ) {
        return '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n"
             . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n"
             . $output;
    }
    return $output;
}
add_filter( 'style_loader_tag', 'etherikmind_preconnect', 10, 2 );


/* ─────────────────────────────────────────────
   8. HELPER — Compte panier (safe)
───────────────────────────────────────────── */
function etherikmind_cart_count() {
    if ( function_exists( 'WC' ) && WC()->cart ) {
        return WC()->cart->get_cart_contents_count();
    }
    return 0;
}
