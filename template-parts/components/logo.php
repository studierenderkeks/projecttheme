<?php
/**
 * Site logo component.
 *
 * Das Logo wird per CSS-Maske (assets/css/header.css) aus assets/images/logo.svg
 * gezeichnet, damit sich seine Farbe beim Hover ändern kann.
 */

$site_name = get_bloginfo( 'name' );
?>
  <a class="site-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $site_name ); ?>">
    <span class="site-logo" aria-hidden="true"></span>
  </a>
