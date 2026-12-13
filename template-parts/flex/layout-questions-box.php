<?php
/**
 * Questions Box
 * Felder: questions_and_importance_text (text), deko_03_milkyway02 (image),
 *         dekoelement_03 (image), deko_04_plink (image), dekoelement_04 (image),
 *         get_some_help_button_02 (link)
 * Design: Figma „questions box“ (Node 5169:342)
 */

$title = trim((string) get_sub_field('questions_and_importance_text'));
$title = $title !== '' ? $title : __('questions and importance', 'projecttheme');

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

$milkyway = $resolve_image(get_sub_field('deko_03_milkyway02'));
$stars_left = $resolve_image(get_sub_field('dekoelement_03'));
$figure = $resolve_image(get_sub_field('deko_04_plink'));
$stars_right = $resolve_image(get_sub_field('dekoelement_04'));

$button = get_sub_field('get_some_help_button_02');
$button_url = is_array($button) && !empty($button['url']) ? (string) $button['url'] : '';
$button_label = is_array($button) && !empty($button['title']) ? (string) $button['title'] : __('get some help', 'projecttheme');
$button_target = is_array($button) && !empty($button['target']) ? (string) $button['target'] : '_self';

$paragraphs = [
  __('If you can see a part of yourself in a monster, please make sure to check out some helplines or contact your doctor of choice.', 'projecttheme'),
  __('If you see a monster clinging to someone you know, it can be difficult to address. Make sure you do not overwhelm the person and give them time and empathy. Many people do not know about their illnesses until to a critical point. It is good to be safe and make sure the people around you are alright. It is always important to be there for someone. Even if the person does not seem to want that, offering a listening ear is always a good start to show someone they are not alone. If the situation is critical, please do not wait and contact a helpline for further instructions.', 'projecttheme'),
];

// Reine Dekoration: ohne alt-Text, für Screenreader versteckt
$render_deko_image = static function (array $image, string $modifier): void {
  $class = 'questions-box__image questions-box__image--' . $modifier;

  if (!empty($image['id'])) {
    echo wp_get_attachment_image($image['id'], 'large', false, [
      'class' => $class,
      'loading' => 'lazy',
      'decoding' => 'async',
      'alt' => '',
      'aria-hidden' => 'true',
    ]);
  } elseif (!empty($image['url'])) {
    echo '<img class="' . esc_attr($class) . '" src="' . esc_url($image['url']) . '" alt="" aria-hidden="true" loading="lazy" decoding="async">';
  }
};

$has_image = static function (array $image): bool {
  return !empty($image['id']) || !empty($image['url']);
};
?>

<div class="questions-box">
  <div class="questions-box__inner">
    <h2 class="questions-box__title"><?php echo esc_html($title); ?></h2>

    <div class="questions-box__panel">
      <?php if ($has_image($milkyway)) : ?>
        <span class="questions-box__circle questions-box__circle--left" aria-hidden="true"></span>
      <?php endif; ?>
      <?php
      $render_deko_image($milkyway, 'milkyway');
      $render_deko_image($stars_left, 'stars-left');
      ?>

      <div class="questions-box__content">
        <?php foreach ($paragraphs as $paragraph) : ?>
          <p class="questions-box__text"><?php echo esc_html($paragraph); ?></p>
        <?php endforeach; ?>

        <?php if ($button_url !== '') : ?>
          <div class="questions-box__action">
            <a
              class="questions-box__button"
              href="<?php echo esc_url($button_url); ?>"
              target="<?php echo esc_attr($button_target); ?>"
              <?php echo $button_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?>
            ><?php echo esc_html($button_label); ?></a>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($has_image($figure)) : ?>
        <span class="questions-box__circle questions-box__circle--right" aria-hidden="true"></span>
      <?php endif; ?>
      <?php
      $render_deko_image($figure, 'figure');
      $render_deko_image($stars_right, 'stars-right');
      ?>
    </div>
  </div>
</div>
