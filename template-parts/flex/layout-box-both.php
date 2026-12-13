<?php
/**
 * Box Both (Box Beide)
 * Felder: help_text (text), get_some_help_button (link), plink_01_help (image),
 *         plink_02_diary (image), once_a_monster_said_text (text),
 *         check_out_monster_diaries (link)
 * Design: Figma „box beide“ (Node 5169:321)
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
  }

  return ['url' => $url, 'label' => $label, 'target' => $target];
};

$resolve_image = static function ($image): array {
  if (is_array($image)) {
    return [
      'id' => !empty($image['ID']) ? (int) $image['ID'] : 0,
      'url' => !empty($image['url']) ? (string) $image['url'] : '',
    ];
  }

  $id = $image ? (int) $image : 0;
  return [
    'id' => $id,
    'url' => $id ? (string) wp_get_attachment_url($id) : '',
  ];
};

$help_button = $resolve_button($help_button, __('get some help', 'projecttheme'));
$diary_button = $resolve_button($diary_button, __('check out monster diaries', 'projecttheme'));
$help_image = $resolve_image($help_image);
$diary_image = $resolve_image($diary_image);

// Titel in drei Teile wie in Figma: „i may“ / „need“ / „help“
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

// Dekorative Bilder: neben Text, der dasselbe sagt, deshalb ohne alt-Text
$render_deko_image = static function (array $image): void {
  if (!empty($image['id'])) {
    echo wp_get_attachment_image($image['id'], 'large', false, [
      'class' => 'box-both__image',
      'loading' => 'lazy',
      'decoding' => 'async',
      'alt' => '',
    ]);
  } elseif (!empty($image['url'])) {
    echo '<img class="box-both__image" src="' . esc_url($image['url']) . '" alt="" loading="lazy" decoding="async">';
  }
};

$render_button = static function (array $button, string $modifier): void {
  if (empty($button['url'])) {
    return;
  }
  printf(
    '<a class="box-both__button box-both__button--%1$s" href="%2$s" target="%3$s"%4$s>%5$s</a>',
    esc_attr($modifier),
    esc_url($button['url']),
    esc_attr($button['target']),
    $button['target'] === '_blank' ? ' rel="noopener noreferrer"' : '',
    esc_html($button['label'])
  );
};
?>

<div class="box-both">
  <div class="box-both__help">
    <div class="box-both__help-copy">
      <h2 class="box-both__help-title">
        <span class="box-both__help-line box-both__help-line--first"><?php echo esc_html($help_first); ?></span>
        <?php if ($help_second !== ''): ?>
          <span class="box-both__help-line box-both__help-line--second"><span><?php echo esc_html($help_second); ?></span></span>
        <?php endif; ?>
        <?php if ($help_third !== ''): ?>
          <span class="box-both__help-line box-both__help-line--third"><?php echo esc_html($help_third); ?></span>
        <?php endif; ?>
      </h2>

      <?php $render_button($help_button, 'help'); ?>
    </div>

    <?php if (!empty($help_image['id']) || !empty($help_image['url'])): ?>
      <figure class="box-both__help-image" aria-hidden="true">
        <?php $render_deko_image($help_image); ?>
      </figure>
    <?php endif; ?>
  </div>

  <div class="box-both__diary">
    <?php if (!empty($diary_image['id']) || !empty($diary_image['url'])): ?>
      <figure class="box-both__diary-image" aria-hidden="true">
        <?php $render_deko_image($diary_image); ?>
      </figure>
    <?php endif; ?>

    <div class="box-both__diary-copy">
      <h2 class="box-both__diary-title">
        <span class="box-both__diary-line box-both__diary-line--first">a monster</span>
        <span class="box-both__diary-line box-both__diary-line--second"><?php echo esc_html($once_text); ?></span>
      </h2>

      <?php $render_button($diary_button, 'diary'); ?>
    </div>
  </div>
</div>
