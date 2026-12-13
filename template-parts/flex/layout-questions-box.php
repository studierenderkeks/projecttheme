<?php
/**
 * Questions Box
 * Fields: questions_and_importance_text, deko_03_milkyway02,
 *         dekoelement_03, deko_04_plink, dekoelement_04
 */

$title = trim((string) get_sub_field('questions_and_importance_text'));
$title = $title !== '' ? $title : __('questions and importance', 'projecttheme');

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

$left_main = $resolve_image(get_sub_field('deko_03_milkyway02'));
$left_deko = $resolve_image(get_sub_field('dekoelement_03'));
$right_main = $resolve_image(get_sub_field('deko_04_plink'));
$right_deko = $resolve_image(get_sub_field('dekoelement_04'));

$body = __('If you can see a part of yourself in a monster, please make sure to check out some helplines or contact your doctor of choice. If you see a monster clinging to someone you know, it can be difficult to address. Make sure you do not overwhelm the person and give them time and empathy. Many people do not know about their illnesses until to a critical point. It is good to be safe and make sure the people around you are alright. It is always important to be there for someone. Even if the person does not seem to want that, offering a listening ear is always a good start to show someone they are not alone. If the situation is critical, please do not wait and contact a helpline for further instructions.', 'projecttheme');
?>

<section class="questions-box" aria-label="<?php echo esc_attr($title); ?>">
  <div class="questions-box__inner">
    <h2 class="questions-box__title"><?php echo esc_html($title); ?></h2>

    <div class="questions-box__panel">
      <?php if (!empty($left_main['id']) || !empty($left_main['url']) || !empty($left_deko['id']) || !empty($left_deko['url'])): ?>
        <div class="questions-box__left-illustration" aria-hidden="true">
          <?php if (!empty($left_main['id'])): ?>
            <?php echo wp_get_attachment_image($left_main['id'], 'large', false, ['class' => 'questions-box__image questions-box__image--left-main', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
          <?php elseif (!empty($left_main['url'])): ?>
            <img class="questions-box__image questions-box__image--left-main" src="<?php echo esc_url($left_main['url']); ?>" alt="" loading="lazy" decoding="async">
          <?php endif; ?>

          <?php if (!empty($left_deko['id'])): ?>
            <?php echo wp_get_attachment_image($left_deko['id'], 'medium', false, ['class' => 'questions-box__image questions-box__image--left-deko', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
          <?php elseif (!empty($left_deko['url'])): ?>
            <img class="questions-box__image questions-box__image--left-deko" src="<?php echo esc_url($left_deko['url']); ?>" alt="" loading="lazy" decoding="async">
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="questions-box__content">
        <p class="questions-box__text"><?php echo esc_html($body); ?></p>
        <div class="questions-box__action">
          <button class="questions-box__button" aria-label="<?php echo esc_attr__('get some help', 'projecttheme'); ?>">
            <?php echo esc_html__('get some help', 'projecttheme'); ?>
          </button>
        </div>
      </div>

      <?php if (!empty($right_main['id']) || !empty($right_main['url']) || !empty($right_deko['id']) || !empty($right_deko['url'])): ?>
        <div class="questions-box__right-illustration" aria-hidden="true">
          <?php if (!empty($right_main['id'])): ?>
            <?php echo wp_get_attachment_image($right_main['id'], 'large', false, ['class' => 'questions-box__image questions-box__image--right-main', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
          <?php elseif (!empty($right_main['url'])): ?>
            <img class="questions-box__image questions-box__image--right-main" src="<?php echo esc_url($right_main['url']); ?>" alt="" loading="lazy" decoding="async">
          <?php endif; ?>

          <?php if (!empty($right_deko['id'])): ?>
            <?php echo wp_get_attachment_image($right_deko['id'], 'medium', false, ['class' => 'questions-box__image questions-box__image--right-deko', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '']); ?>
          <?php elseif (!empty($right_deko['url'])): ?>
            <img class="questions-box__image questions-box__image--right-deko" src="<?php echo esc_url($right_deko['url']); ?>" alt="" loading="lazy" decoding="async">
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
