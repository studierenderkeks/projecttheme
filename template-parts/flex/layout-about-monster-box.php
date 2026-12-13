<?php
/**
 * About Monster Box
 * Felder: title (text), lead (text), text (wysiwyg)
 */

$title = get_sub_field('title') ?: __('about the monsters ...', 'projecttheme');
$lead  = get_sub_field('lead') ?: __('Healing takes time, and asking for help is a courageous first step.', 'projecttheme');
$text  = get_sub_field('text');
$img_base = get_template_directory_uri() . '/assets/images/monster-box';
?>
<section class="projecttheme-about-monster-box" aria-label="<?php echo esc_attr($title); ?>">
  <div class="projecttheme-about-monster-box__inner">
    <div class="projecttheme-about-monster-box__scene" aria-hidden="true">
      <div class="projecttheme-about-monster-box__badge">
        <span>visit</span>
        <span>the</span>
        <span>town</span>
      </div>
    </div>

    <div class="projecttheme-about-monster-box__meta">
      <h2 class="projecttheme-about-monster-box__title"><?php echo esc_html($title); ?></h2>
      <div class="projecttheme-about-monster-box__visual" aria-hidden="true">
      </div>
    </div>

    <div class="projecttheme-about-monster-box__content">
      <img class="projecttheme-about-monster-box__deko projecttheme-about-monster-box__deko--left" src="<?php echo esc_url($img_base . '/dekoelement_01.png'); ?>" alt="" aria-hidden="true">
      <img class="projecttheme-about-monster-box__deko projecttheme-about-monster-box__deko--right" src="<?php echo esc_url($img_base . '/dekoelement_02.png'); ?>" alt="" aria-hidden="true">
      <img class="projecttheme-about-monster-box__illustration projecttheme-about-monster-box__illustration--left" src="<?php echo esc_url($img_base . '/dekoillustration_01.png'); ?>" alt="" aria-hidden="true">
      <img class="projecttheme-about-monster-box__illustration projecttheme-about-monster-box__illustration--right" src="<?php echo esc_url($img_base . '/dekoillustration_02.png'); ?>" alt="" aria-hidden="true">

      <p class="projecttheme-about-monster-box__lead"><?php echo esc_html($lead); ?></p>
      <?php if ($text): ?>
        <div class="projecttheme-about-monster-box__body rte"><?php echo wp_kses_post($text); ?></div>
      <?php endif; ?>
    </div>
  </div>
</section>
