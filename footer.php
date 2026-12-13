</div><!-- #content -->

<?php
/**
 * Globaler Footer für alle Seiten.
 * Design: Figma „footer“ der Unterseiten (Node 5213:353)
 */

$support_numbers = [
  'Notruf: 144',
  'Telefonseelsorge: 142',
  'Rat auf Draht: 147',
  'Ö3-Kummernummer: 116 123',
  'Frauenhelpline: 0800 222 555',
  'Männernotruf: 0800 246 247',
];

$information_links = [
  'about'           => home_url( '/about-monsters/' ),
  'characters'      => home_url( '/characters/' ),
  'monster diaries' => home_url( '/monster-diaries/' ),
  'help'            => home_url( '/get-help/' ),
  'impressum'       => home_url( '/impressum/' ),
  'privacy policy'  => home_url( '/privacy-policy/' ),
];
?>
  <footer id="colophon" class="site-footer">
    <div class="site-footer__illustration" aria-hidden="true">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/dekosterne-white-3.png' ); ?>" alt="" width="1640" height="2360" loading="lazy" decoding="async">
    </div>

    <div class="site-footer__linkboxes">
      <div class="site-footer__linkbox">
        <h2 class="site-footer__title"><?php esc_html_e( 'mental health support services', 'textdomaintomodify' ); ?></h2>
        <ul class="site-footer__list">
          <?php foreach ( $support_numbers as $number ) : ?>
            <li><?php echo esc_html( $number ); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <nav class="site-footer__linkbox site-footer__linkbox--info" aria-label="<?php esc_attr_e( 'Information', 'textdomaintomodify' ); ?>">
        <h2 class="site-footer__title"><?php esc_html_e( 'information', 'textdomaintomodify' ); ?></h2>
        <ul class="site-footer__list">
          <?php foreach ( $information_links as $label => $url ) : ?>
            <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
