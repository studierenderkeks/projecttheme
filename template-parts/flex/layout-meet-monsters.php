<?php
/**
 * Meet Monsters
 * Felder: meet_the_monsters_text (text), character_overview (link), contact_illustration (image)
 * Design: Figma „meet monsters box“ (Node 5276:2982)
 */

$button = get_sub_field('character_overview');
$image = get_sub_field('contact_illustration');

$button_url = '';
$button_title = __('character overview', 'projecttheme');
$button_target = '_self';

if (is_array($button)) {
  $button_url = !empty($button['url']) ? (string) $button['url'] : '';
  $button_title = !empty($button['title']) ? (string) $button['title'] : $button_title;
  $button_target = !empty($button['target']) ? (string) $button['target'] : '_self';
}

$image_id = 0;
$image_url = '';
$image_alt = '';

if (is_array($image)) {
  $image_id = !empty($image['ID']) ? (int) $image['ID'] : 0;
  $image_url = !empty($image['url']) ? (string) $image['url'] : '';
  $image_alt = !empty($image['alt']) ? (string) $image['alt'] : '';
} elseif ($image) {
  $image_id = (int) $image;
}
?>

<section class="meet-monsters" aria-label="<?php esc_attr_e('Meet the monsters', 'projecttheme'); ?>">
  <div class="meet-monsters__content">
    <div class="meet-monsters__copy">
      <h2 class="meet-monsters__title">
        <span class="meet-monsters__title-first">meet the</span>
        <span class="meet-monsters__title-second">monsters</span>
      </h2>

      <?php if ($button_url): ?>
        <a class="meet-monsters__button"
           href="<?php echo esc_url($button_url); ?>"
           target="<?php echo esc_attr($button_target); ?>"
           <?php if ($button_target === '_blank'): ?>rel="noopener noreferrer"<?php endif; ?>>
          <?php echo esc_html($button_title); ?>
        </a>
      <?php endif; ?>
    </div>

    <?php if ($image_id || $image_url): ?>
      <figure class="meet-monsters__image">
        <?php if ($image_id): ?>
          <?php echo wp_get_attachment_image($image_id, 'full', false, [
            'class' => 'meet-monsters__img',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]); ?>
        <?php else: ?>
          <img class="meet-monsters__img" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </figure>
    <?php endif; ?>
  </div>
</section>
