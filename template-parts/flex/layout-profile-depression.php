<?php
/**
 * Profile — Depression
 * Fields: profile_depression, dekoelement_05
 */

$title = trim((string) get_sub_field('profile_depression'));
$deco = get_sub_field('dekoelement_05');

$title = $title !== '' ? $title : 'profile';

$deco_id = 0;
$deco_url = '';
$deco_alt = '';

if (is_array($deco)) {
  $deco_id = !empty($deco['ID']) ? (int) $deco['ID'] : 0;
  $deco_url = !empty($deco['url']) ? (string) $deco['url'] : '';
  $deco_alt = !empty($deco['alt']) ? (string) $deco['alt'] : '';
} elseif ($deco) {
  $deco_id = (int) $deco;
}

$profile_rows = [
  ['label' => 'first name:', 'value' => 'depression'],
  ['label' => 'last name:', 'value' => 'disorder'],
  ['label' => 'domicile:', 'value' => 'monster village, feelstreet 01'],
  ['label' => 'favorite color:', 'value' => 'blue'],
  ['label' => 'favorite food:', 'value' => 'nuts'],
  ['label' => 'favorite music:', 'value' => 'slow ballads'],
  ['label' => 'hobbies:', 'value' => 'sleeping, eating, appreciating nature, reading, watching tv'],
  ['label' => 'goals:', 'value' => 'taking little steps one after another, appreciating the day and allowing myself to be proud for how far I came'],
];
?>

<section class="profile-depression" aria-label="Depression profile">
  <div class="profile-depression__inner">
    <div class="profile-depression__content">
      <h2 class="profile-depression__title"><?php echo esc_html(strtolower($title)); ?></h2>

      <div class="profile-depression__card">
        <?php foreach ($profile_rows as $row): ?>
          <div class="profile-depression__row">
            <p class="profile-depression__label"><?php echo esc_html($row['label']); ?></p>
            <p class="profile-depression__value"><?php echo esc_html($row['value']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($deco_id || $deco_url): ?>
      <figure class="profile-depression__deco" aria-hidden="true">
        <?php if ($deco_id): ?>
          <?php echo wp_get_attachment_image($deco_id, 'full', false, [
            'class' => 'profile-depression__deco-image',
            'loading' => 'lazy',
            'decoding' => 'async',
            'alt' => $deco_alt,
          ]); ?>
        <?php else: ?>
          <img class="profile-depression__deco-image" src="<?php echo esc_url($deco_url); ?>" alt="<?php echo esc_attr($deco_alt); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </figure>
    <?php endif; ?>
  </div>
</section>
