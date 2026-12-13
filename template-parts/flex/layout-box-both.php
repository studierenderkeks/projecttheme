<?php
/**
 * Box Both (Box Beide)
 * Fields: help_text, get_some_help_button, plink_01_help,
 *         plink_02_diary, once_a_monster_said_text,
 *         check_out_monster_diaries
 */

$help_text = trim((string) get_sub_field('help_text'));
$once_text = trim((string) get_sub_field('once_a_monster_said_text'));
$help_button = get_sub_field('get_some_help_button');
$diary_button = get_sub_field('check_out_monster_diaries');
$help_image = get_sub_field('plink_01_help');
$diary_image = get_sub_field('plink_02_diary');

$help_text = $help_text !== '' ? $help_text : 'i may need help';
$once_text = $once_text !== '' ? $once_text : 'once said ...';

$resolve_button = static function ($button, $fallback_label): array {
  $url = '';
  $label = $fallback_label;
  $target = '_self';

  if (is_array($button)) {
    $url = !empty($button['url']) ? (string) $button['url'] : '';
    $label = !empty($button['title']) ? (string) $button['title'] : $label;
    $target = !empty($button['target']) ? (string) $button['target'] : '_self';
  } elseif (is_string($button) && $button !== '') {
    $url = $button;
  }

  return ['url' => $url, 'label' => $label, 'target' => $target];
};

$resolve_image = static function ($image): array {
  if (is_array($image)) {
    return [
      'id' => !empty($image['ID']) ? (int) $image['ID'] : 0,
      'url' => !empty($image['url']) ? (string) $image['url'] : '',
      'alt' => !empty($image['alt']) ? (string) $image['alt'] : '',
    ];
  }

  $id = $image ? (int) $image : 0;
  return [
    'id' => $id,
    'url' => $id ? (string) wp_get_attachment_url($id) : '',
    'alt' => $id ? (string) get_post_meta($id, '_wp_attachment_image_alt', true) : '',
  ];
};

$help_button = $resolve_button($help_button, __('get some help', 'projecttheme'));
$diary_button = $resolve_button($diary_button, __('check out monster diaries', 'projecttheme'));
$help_image = $resolve_image($help_image);
$diary_image = $resolve_image($diary_image);

$help_words = preg_split('/\s+/', $help_text);
if (count($help_words) >= 4) {
  $help_first = $help_words[0] . ' ' . $help_words[1];
  $help_second = $help_words[2];
  $help_third = implode(' ', array_slice($help_words, 3));
} elseif (count($help_words) === 3) {
  $help_first = $help_words[0] . ' ' . $help_words[1];
  $help_second = $help_words[2];
  $help_third = '';
} else {
  $help_first = $help_text;
  $help_second = '';
  $help_third = '';
}
?>

<div class="box-both">
  <div class="box-both__help">
    <div class="box-both__help-copy">
      <div class="box-both__help-title" aria-label="<?php echo esc_attr($help_text); ?>">
        <span class="box-both__help-line box-both__help-line--first"><?php echo esc_html($help_first); ?></span>
        <?php if ($help_second !== ''): ?>
          <span class="box-both__help-line box-both__help-line--second"><?php echo esc_html($help_second); ?></span>
        <?php endif; ?>
        <?php if ($help_third !== ''): ?>
          <span class="box-both__help-line box-both__help-line--third"><?php echo esc_html($help_third); ?></span>
        <?php endif; ?>
      </div>

      <?php if (!empty($help_button['url'])): ?>
        <a class="box-both__button box-both__button--help"
           href="<?php echo esc_url($help_button['url']); ?>"
           target="<?php echo esc_attr($help_button['target']); ?>"
           <?php if ($help_button['target'] === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>>
          <?php echo esc_html($help_button['label']); ?>
        </a>
      <?php else: ?>
        <span class="box-both__button box-both__button--help" aria-hidden="true">
          <?php echo esc_html($help_button['label']); ?>
        </span>
      <?php endif; ?>
    </div>

    <?php if (!empty($help_image['id']) || !empty($help_image['url'])): ?>
      <figure class="box-both__help-image">
        <?php if (!empty($help_image['id'])): ?>
          <?php echo wp_get_attachment_image($help_image['id'], 'large', false, ['class' => 'box-both__image', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $help_image['alt']]); ?>
        <?php else: ?>
          <img class="box-both__image" src="<?php echo esc_url($help_image['url']); ?>" alt="<?php echo esc_attr($help_image['alt']); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </figure>
    <?php endif; ?>
  </div>

  <div class="box-both__diary">
    <?php if (!empty($diary_image['id']) || !empty($diary_image['url'])): ?>
      <figure class="box-both__diary-image">
        <?php if (!empty($diary_image['id'])): ?>
          <?php echo wp_get_attachment_image($diary_image['id'], 'large', false, ['class' => 'box-both__image', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => $diary_image['alt']]); ?>
        <?php else: ?>
          <img class="box-both__image" src="<?php echo esc_url($diary_image['url']); ?>" alt="<?php echo esc_attr($diary_image['alt']); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </figure>
    <?php endif; ?>

    <div class="box-both__diary-copy">
      <div class="box-both__diary-title">
        <span class="box-both__diary-line box-both__diary-line--first">a monster</span>
        <span class="box-both__diary-line box-both__diary-line--second"><?php echo esc_html($once_text); ?></span>
      </div>

      <?php if (!empty($diary_button['url'])): ?>
        <a class="box-both__button box-both__button--diary"
           href="<?php echo esc_url($diary_button['url']); ?>"
           target="<?php echo esc_attr($diary_button['target']); ?>"
           <?php if ($diary_button['target'] === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>>
          <?php echo esc_html($diary_button['label']); ?>
        </a>
      <?php else: ?>
        <span class="box-both__button box-both__button--diary" aria-hidden="true">
          <?php echo esc_html($diary_button['label']); ?>
        </span>
      <?php endif; ?>
    </div>
  </div>
</div>
