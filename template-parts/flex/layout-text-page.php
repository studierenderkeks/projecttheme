<?php
/**
 * Textseite (gemeinsames Template für die Layouts „impressum“ und „privacy_policy“)
 * Felder: title (text), text (wysiwyg)
 * Design: kein Figma-Design; Titel wie 404-Seite, Fließtext wie Monster-Seiten
 */

$title = trim((string) get_sub_field('title'));
$text  = (string) get_sub_field('text');

if ($title === '' && trim(wp_strip_all_tags($text)) === '') {
  return;
}
?>

<div class="text-page">
  <?php if ($title !== '') : ?>
    <h1 class="text-page__title"><?php echo esc_html($title); ?></h1>
  <?php endif; ?>

  <?php if (trim(wp_strip_all_tags($text)) !== '') : ?>
    <div class="text-page__content">
      <?php echo wp_kses_post($text); ?>
    </div>
  <?php endif; ?>
</div>
