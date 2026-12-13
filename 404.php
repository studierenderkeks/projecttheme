<?php
/**
 * 404-Seite: „please wait … this page is still under construction …“
 * Design: Figma „desktop - 404“ (Node 5213:773)
 */

get_header();

$illustration_url = get_template_directory_uri() . '/assets/images/404/under-construction.png';
?>

  <main id="main" class="site-main error-404">
    <h1 class="error-404__title"><?php esc_html_e( 'please wait ...', 'textdomaintomodify' ); ?></h1>
    <p class="error-404__subtitle"><?php esc_html_e( 'this page is still under construction ...', 'textdomaintomodify' ); ?></p>

    <div class="error-404__illustration">
      <img
        src="<?php echo esc_url( $illustration_url ); ?>"
        alt="<?php esc_attr_e( 'Ein Monster mit Bauhelm steht neben einer Baustellen-Absperrung', 'textdomaintomodify' ); ?>"
        width="2360"
        height="1640"
        decoding="async"
      >
    </div>
  </main>

<?php
get_footer();
