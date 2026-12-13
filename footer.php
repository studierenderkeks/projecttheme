</div><!-- #content -->

<?php
$has_footer_module = false;

if (function_exists('have_rows') && function_exists('get_field')) {
  if (have_rows('page_modules', get_queried_object_id())) {
    while (have_rows('page_modules', get_queried_object_id())) {
      the_row();
      if (get_row_layout() === 'footer') {
        $has_footer_module = true;
        break;
      }
    }
  }
}

if (!$has_footer_module):
?>
  <footer id="colophon" class="site-footer" aria-label="Footer">
    <div class="footer-module__inner footer-content">
      <div class="footer-module__illustration">
        <img class="footer-module__image" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dekosterne-white-3.png'); ?>" alt="" loading="lazy" decoding="async">
      </div>

      <div class="footer-module__linkboxes">
        <div class="footer-module__linkbox footer-module__support">
          <h2>mental health support services</h2>
          <ul>
            <li>Notruf: 144</li>
            <li>Telefonseelsorge: 142</li>
            <li>Rat auf Draht: 147</li>
            <li>Ö3-Kummernummer: 116 123</li>
            <li>Frauenhelpline: 0800 222 555</li>
            <li>Männernotruf: 0800 246 247</li>
          </ul>
        </div>

        <nav class="footer-module__linkbox footer-module__information" aria-label="Information">
          <h2>information</h2>
          <ul>
            <li><a href="<?php echo esc_url(home_url('/about')); ?>">about</a></li>
            <li><a href="<?php echo esc_url(home_url('/characters')); ?>">characters</a></li>
            <li><a href="<?php echo esc_url(home_url('/monster-diaries')); ?>">monster diaries</a></li>
            <li><a href="<?php echo esc_url(home_url('/help')); ?>">help</a></li>
            <li><a href="<?php echo esc_url(home_url('/impressum')); ?>">impressum</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </footer><!-- #colophon -->
<?php endif; ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
