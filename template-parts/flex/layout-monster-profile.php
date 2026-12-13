<?php
/**
 * Monster Profile (Steckbrief einer Monster-Seite)
 * Felder: profile_title (text), profile_variant (select: depression|anxiety|ed|ocd),
 *         profile_deko (image, dekorativ),
 *         profile_rows (repeater): label (text), value (text)
 * Design: Figma „profile part“ der Monster-Seiten, z. B. Depression (Node 5213:396)
 */

$title = trim((string) get_sub_field('profile_title'));
$title = $title !== '' ? $title : __('profile', 'projecttheme');
$variant = (string) get_sub_field('profile_variant');
$variant = in_array($variant, ['depression', 'anxiety', 'ed', 'ocd'], true) ? $variant : 'depression';
$deko = get_sub_field('profile_deko');
$rows = get_sub_field('profile_rows');
$rows = is_array($rows) ? $rows : [];

$deko_id = is_array($deko) && !empty($deko['ID']) ? (int) $deko['ID'] : (int) $deko;
?>

<div class="monster-profile monster-profile--<?php echo esc_attr($variant); ?>">
  <div class="monster-profile__inner">
    <h2 class="monster-profile__title"><?php echo esc_html($title); ?></h2>

    <?php if ($rows) : ?>
      <dl class="monster-profile__box">
        <?php foreach ($rows as $row) :
          $label = trim((string) ($row['label'] ?? ''));
          $value = trim((string) ($row['value'] ?? ''));
          if ($label === '' && $value === '') {
            continue;
          }
          ?>
          <div class="monster-profile__row">
            <dt class="monster-profile__label"><?php echo esc_html($label); ?></dt>
            <dd class="monster-profile__value"><?php echo esc_html($value); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    <?php endif; ?>
  </div>

  <?php if ($deko_id) : ?>
    <div class="monster-profile__deko" aria-hidden="true">
      <?php echo wp_get_attachment_image($deko_id, 'full', false, [
        'class' => 'monster-profile__deko-img',
        'alt' => '',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>
</div>
