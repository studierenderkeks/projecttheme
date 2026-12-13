<?php
/**
 * Visit the Village
 * Felder: visit_village_image (image), visit_the_town (link), about_the_monsters_text (text),
 *         deko_01_milkyway, deko_02_star, deko_element_01, deko_element_02 (image)
 * Design: Figma „about monster box“ (Node 5169:292)
 */

$image = get_sub_field('visit_village_image');
$link  = get_sub_field('visit_the_town');
$about_text = get_sub_field('about_the_monsters_text');

$deko_01_milkyway = get_sub_field('deko_01_milkyway');
$deko_02_star = get_sub_field('deko_02_star');
$deko_element_01 = get_sub_field('deko_element_01');
$deko_element_02 = get_sub_field('deko_element_02');

$image_id = 0;
$image_url = '';
$image_alt = '';

if (is_array($image)) {
  $image_id = !empty($image['ID']) ? (int) $image['ID'] : 0;
  $image_url = !empty($image['url']) ? $image['url'] : '';
  $image_alt = !empty($image['alt']) ? $image['alt'] : '';
} elseif ($image) {
  $image_id = (int) $image;
}

$resolve_image = static function ($img): array {
  $id = 0;
  $url = '';
  $alt = '';

  if (is_array($img)) {
    $id = !empty($img['ID']) ? (int) $img['ID'] : 0;
    $url = !empty($img['url']) ? (string) $img['url'] : '';
    $alt = !empty($img['alt']) ? (string) $img['alt'] : '';
  } elseif ($img) {
    $id = (int) $img;
  }

  return [
    'id' => $id,
    'url' => $url,
    'alt' => $alt,
  ];
};

$deko_01_milkyway = $resolve_image($deko_01_milkyway);
$deko_02_star = $resolve_image($deko_02_star);
$deko_element_01 = $resolve_image($deko_element_01);
$deko_element_02 = $resolve_image($deko_element_02);

$link_url = '';
$link_title = '';
$link_target = '_self';

if (is_array($link)) {
  $link_url = !empty($link['url']) ? $link['url'] : '';
  $link_title = !empty($link['title']) ? $link['title'] : '';
  $link_target = !empty($link['target']) ? $link['target'] : '_self';
} elseif (is_string($link) && $link !== '') {
  $link_url = $link;
}

$link_title = $link_title ?: __('visit the town', 'projecttheme');
$link_rel = $link_target === '_blank' ? 'noopener noreferrer' : '';

$about_title = __('about the monsters ...', 'projecttheme');
$about_lead = __('Healing takes time, and asking for help is a courageous first step.', 'projecttheme');
// Fließtext: eigener Text aus ACF oder die drei Absätze aus Figma
$about_text = trim((string) $about_text);
$about_paragraphs = $about_text !== ''
  ? [$about_text]
  : [
    __('Mental Monsters were created to educate people about mental illnesses.', 'projecttheme'),
    __('With each monster representing a mental illness, the mental monsters are for people to understand and for people to feel safe.', 'projecttheme'),
    __('Mental illnesses sometimes are hard to understand for people with no touchpoints to it and especially children who struggle with understanding someone else\'s thoughts and feelings. Through creating a character that impersonates the symptoms of an illness and describes how it feels in its own point of view, it helps relate to the thoughts and feelings with that specific disability/disorder better. The monsters also can be used as a showpiece in an educational aspect for teachers, therapists, psychologists or psychiatrists.', 'projecttheme'),
  ];

$star_url = get_template_directory_uri() . '/assets/images/dekosterne-white-3.png';
?>

<div class="visit-village">
  <?php if ($image_id || $image_url): ?>
    <div class="visit-village__scene">
      <figure class="visit-village__image mb-0">
        <?php if ($image_id): ?>
          <?php echo wp_get_attachment_image($image_id, 'full', false, [
            'class'    => 'visit-village__img',
            'loading'  => 'lazy',
            'decoding' => 'async',
            'alt'      => $image_alt,
          ]); ?>
        <?php else: ?>
          <img class="visit-village__img" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </figure>

      <?php if ($link_url): ?>
        <a class="visit-village__button"
          href="<?php echo esc_url($link_url); ?>"
          target="<?php echo esc_attr($link_target); ?>"
          aria-label="<?php echo esc_attr($link_title); ?>"
          <?php if ($link_rel): ?>rel="<?php echo esc_attr($link_rel); ?>"<?php endif; ?>>
          <span class="visit-village__button-line visit-village__button-line--visit">visit</span>
          <span class="visit-village__button-line visit-village__button-line--the">the</span>
          <span class="visit-village__button-line visit-village__button-line--town">town</span>
          <span class="visit-village__button-star" aria-hidden="true">
            <img src="<?php echo esc_url($star_url); ?>" alt="" width="1640" height="2360" loading="lazy" decoding="async">
          </span>
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <section class="visit-village__about" aria-label="<?php echo esc_attr($about_title); ?>">
    <h2 class="visit-village__about-title"><?php echo esc_html($about_title); ?></h2>

    <?php if ($deko_element_01['id'] || $deko_element_01['url']): ?>
      <div class="visit-village__deko visit-village__deko--element-1" aria-hidden="true">
        <?php if ($deko_element_01['id']): ?>
          <?php echo wp_get_attachment_image($deko_element_01['id'], 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => $deko_element_01['alt']]); ?>
        <?php else: ?>
          <img src="<?php echo esc_url($deko_element_01['url']); ?>" alt="<?php echo esc_attr($deko_element_01['alt']); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($deko_01_milkyway['id'] || $deko_01_milkyway['url']): ?>
      <div class="visit-village__deko visit-village__deko--milkyway" aria-hidden="true">
        <?php if ($deko_01_milkyway['id']): ?>
          <?php echo wp_get_attachment_image($deko_01_milkyway['id'], 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => $deko_01_milkyway['alt']]); ?>
        <?php else: ?>
          <img src="<?php echo esc_url($deko_01_milkyway['url']); ?>" alt="<?php echo esc_attr($deko_01_milkyway['alt']); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($deko_element_02['id'] || $deko_element_02['url']): ?>
      <div class="visit-village__deko visit-village__deko--element-2" aria-hidden="true">
        <?php if ($deko_element_02['id']): ?>
          <?php echo wp_get_attachment_image($deko_element_02['id'], 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => $deko_element_02['alt']]); ?>
        <?php else: ?>
          <img src="<?php echo esc_url($deko_element_02['url']); ?>" alt="<?php echo esc_attr($deko_element_02['alt']); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($deko_02_star['id'] || $deko_02_star['url']): ?>
      <div class="visit-village__deko visit-village__deko--star" aria-hidden="true">
        <?php if ($deko_02_star['id']): ?>
          <?php echo wp_get_attachment_image($deko_02_star['id'], 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => $deko_02_star['alt']]); ?>
        <?php else: ?>
          <img src="<?php echo esc_url($deko_02_star['url']); ?>" alt="<?php echo esc_attr($deko_02_star['alt']); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="visit-village__about-box">
      <p class="visit-village__about-lead"><?php echo esc_html($about_lead); ?></p>
      <div class="visit-village__about-body">
        <?php foreach ($about_paragraphs as $paragraph): ?>
          <p><?php echo esc_html($paragraph); ?></p>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>
