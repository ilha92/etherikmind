<?php
/**
 * EtherikMind — Template de secours
 * Redirige vers la page d'accueil si aucun autre template ne correspond.
 */
get_header();
?>

<section class="s" style="min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center">
  <div class="s-in">
    <div class="tag">EtherikMind</div>
    <h2 class="h2">Page en construction</h2>
    <p class="lead" style="margin:20px auto 40px">Cette page sera bientôt disponible. En attendant, découvre nos guides ésotériques.</p>
    <a class="btn btn-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <span>Retour à l'accueil</span>
    </a>
  </div>
</section>

<?php get_footer(); ?>
