<?php
/**
 * Village (Characters-Seite „monster village“)
 * Felder: village_background_image (image), village_introduction_text (textarea),
 *         houses (repeater, max. 4; Reihenfolge = Position im Dorf):
 *           house_image (image), house_image_hover (image), monster_page (page_link), monster_name (text)
 * Design: Figma „desktop - village (final)“ (Node 5213:332)
 */

$background = get_sub_field('village_background_image');
$intro = (string) get_sub_field('village_introduction_text');
$houses = get_sub_field('houses');
$houses = is_array($houses) ? array_slice($houses, 0, 4) : [];

$image_id = static function ($image): int {
  if (is_array($image)) {
    return !empty($image['ID']) ? (int) $image['ID'] : 0;
  }
  return $image ? (int) $image : 0;
};

$background_id = $image_id($background);
?>

<div class="monster-village">
  <h1 class="visually-hidden"><?php echo esc_html(get_the_title()); ?></h1>

  <?php if ($background_id) : ?>
    <div class="monster-village__background" aria-hidden="true">
      <?php echo wp_get_attachment_image($background_id, 'full', false, [
        'class' => 'monster-village__background-img',
        'alt' => '',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>

  <?php if (trim(wp_strip_all_tags($intro)) !== '') : ?>
    <div class="monster-village__intro"><?php echo wp_kses_post($intro); ?></div>
  <?php endif; ?>

  <?php foreach ($houses as $index => $house) :
    $house_id = $image_id($house['house_image'] ?? 0);
    $hover_id = $image_id($house['house_image_hover'] ?? 0);
    $url = !empty($house['monster_page']) ? (string) $house['monster_page'] : '';
    $name = trim((string) ($house['monster_name'] ?? ''));

    if (!$house_id || $url === '') {
      continue;
    }

    $label = $name !== ''
      /* translators: %s: Name des Monsters */
      ? sprintf(__('visit %s', 'projecttheme'), $name)
      : __('visit this monster', 'projecttheme');
    ?>
    <a class="monster-village__house monster-village__house--<?php echo esc_attr((string) ($index + 1)); ?>" href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($label); ?>">
      <?php echo wp_get_attachment_image($house_id, 'full', false, [
        'class' => 'monster-village__house-img',
        'alt' => '',
        'loading' => 'lazy',
        'decoding' => 'async',
        'sizes' => '(min-width: 1200px) 50vw, 100vw',
      ]); ?>
      <?php if ($hover_id) : ?>
        <?php echo wp_get_attachment_image($hover_id, 'full', false, [
          'class' => 'monster-village__house-img monster-village__house-img--hover',
          'alt' => '',
          'loading' => 'lazy',
          'decoding' => 'async',
          'sizes' => '(min-width: 1200px) 50vw, 100vw',
        ]); ?>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
</div>
