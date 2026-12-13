<?php
/**
 * Monster Characteristic (oberer Bereich einer Monster-Seite)
 * Felder: monster_name (text), monster_subtitle (text), title_variant (select: depression|anxiety|ed|ocd),
 *         monster_illustration (image), monster_text (textarea), monster_quote (textarea)
 * Design: Figma „characteristic“ der Monster-Seiten, z. B. Depression (Node 5213:385)
 */

$name = trim((string) get_sub_field('monster_name'));
$subtitle = trim((string) get_sub_field('monster_subtitle'));
$variant = (string) get_sub_field('title_variant');
$variant = in_array($variant, ['depression', 'anxiety', 'ed', 'ocd'], true) ? $variant : 'depression';
$illustration = get_sub_field('monster_illustration');
$text = trim((string) get_sub_field('monster_text'));
$quote = trim((string) get_sub_field('monster_quote'));

$illustration_id = is_array($illustration) && !empty($illustration['ID']) ? (int) $illustration['ID'] : (int) $illustration;

// Leerzeile = neuer Block, einfacher Zeilenumbruch = neue Zeile innerhalb des Blocks
$blocks = $text !== '' ? array_filter(array_map('trim', preg_split('/\R\s*\R/', $text))) : [];
?>

<div class="monster-characteristic monster-characteristic--<?php echo esc_attr($variant); ?>">
  <div class="monster-characteristic__copy">
    <?php if ($name !== '') : ?>
      <h1 class="monster-characteristic__title">
        <span class="monster-characteristic__name"><?php echo esc_html($name); ?></span>
        <span class="monster-characteristic__monster"><?php esc_html_e('monster', 'projecttheme'); ?></span>
        <?php if ($subtitle !== '') : ?>
          <span class="monster-characteristic__subtitle"><?php echo esc_html($subtitle); ?></span>
        <?php endif; ?>
      </h1>
    <?php endif; ?>

    <?php if ($blocks || $quote !== '') : ?>
      <div class="monster-characteristic__text">
        <?php foreach ($blocks as $block) : ?>
          <p><?php echo nl2br(esc_html($block), false); ?></p>
        <?php endforeach; ?>

        <?php if ($quote !== '') : ?>
          <blockquote class="monster-characteristic__quote"><p><?php echo nl2br(esc_html($quote), false); ?></p></blockquote>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($illustration_id) : ?>
    <figure class="monster-characteristic__illustration">
      <?php echo wp_get_attachment_image($illustration_id, 'full', false, [
        'class' => 'monster-characteristic__image',
        'decoding' => 'async',
      ]); ?>
    </figure>
  <?php endif; ?>
</div>
