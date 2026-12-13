<?php
/**
 * Footer
 * Fields: dekoillustration_03, support_linkbox, information_linkbox
 */

$illustration = get_sub_field('dekoillustration_03');
$support_title = trim((string) get_sub_field('support_linkbox'));
$information_title = trim((string) get_sub_field('information_linkbox'));

$support_title = $support_title !== '' ? $support_title : 'mental health support services';
$information_title = $information_title !== '' ? $information_title : 'information';

$illustration_id = 0;
$illustration_url = '';
$illustration_alt = '';

if (is_array($illustration)) {
  $illustration_id = !empty($illustration['ID']) ? (int) $illustration['ID'] : 0;
  $illustration_url = !empty($illustration['url']) ? (string) $illustration['url'] : '';
  $illustration_alt = !empty($illustration['alt']) ? (string) $illustration['alt'] : '';
} elseif ($illustration) {
  $illustration_id = (int) $illustration;
}

$support_links = [
  'Notruf: 144',
  'Telefonseelsorge: 142',
  'Rat auf Draht: 147',
  'Ö3-Kummernummer: 116 123',
  'Frauenhelpline: 0800 222 555',
  'Männernotruf: 0800 246 247',
];

$information_links = [
  'about' => home_url('/about'),
  'characters' => home_url('/characters'),
  'monster diaries' => home_url('/monster-diaries'),
  'help' => home_url('/help'),
  'impressum' => home_url('/impressum'),
];
?>

<section class="footer-module" aria-label="Footer">
  <div class="footer-module__inner">
    <div class="footer-module__illustration">
      <?php if ($illustration_id): ?>
        <?php echo wp_get_attachment_image($illustration_id, 'full', false, [
          'class' => 'footer-module__image',
          'loading' => 'lazy',
          'decoding' => 'async',
          'alt' => $illustration_alt,
        ]); ?>
      <?php elseif ($illustration_url): ?>
        <img class="footer-module__image" src="<?php echo esc_url($illustration_url); ?>" alt="<?php echo esc_attr($illustration_alt); ?>" loading="lazy" decoding="async">
      <?php else: ?>
        <img class="footer-module__image" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/dekosterne-white-3.png'); ?>" alt="" loading="lazy" decoding="async">
      <?php endif; ?>
    </div>

    <div class="footer-module__linkboxes">
      <div class="footer-module__linkbox footer-module__support">
        <h2><?php echo esc_html($support_title); ?></h2>
        <ul>
          <?php foreach ($support_links as $support_link): ?>
            <li><?php echo esc_html($support_link); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <nav class="footer-module__linkbox footer-module__information" aria-label="Information">
        <h2><?php echo esc_html($information_title); ?></h2>
        <ul>
          <?php foreach ($information_links as $label => $url): ?>
            <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </div>
</section>
