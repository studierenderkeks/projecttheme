<?php
/**
 * Characteristic — Depression
 * Fields: depression_title, depression_introduction_text, depression_quote, depression_illustration
 */

$title = trim((string) get_sub_field('depression_title'));
$introduction = trim((string) get_sub_field('depression_introduction_text'));
$quote = trim((string) get_sub_field('depression_quote'));
$image = get_sub_field('depression_illustration');

$title = $title !== '' ? $title : 'depression';
$introduction = $introduction !== '' ? $introduction : "Hello! I am depression. I have a huge black hole in my belly, that grows bigger with every tear I shed. It makes me feel sad. And sometimes, when it grows so big that I can feel it even in my head, I get this feeling of emptiness. That’s because the hole takes so much space, that i can’t feel anything else anymore. No happiness. No fear. No, not even sadness. Then I just feel nothing.\nBut I learn how to react in those situations, thanks to Doki. So it will be alright. She says I just have to keep going. The only problem is that moving is a bit difficult at times. I tend to stick to the ground. And as longer as I stand there, the deeper I sink in and the harder I get out.\n\nOne day I lost something. It is very important to me. I call it the spark. It made my life fun and gave me the energy to do all the things I love. Doki now helps me with finding the spark again, so I can do all the things I used to love. It’s important to always take care of your spark. If you sometimes can’t find it as well, tell someone. They will help you catch it before it is as far away as mine.";
$quote = $quote !== '' ? $quote : '“the black hole keeps me so busy, I neither can find the time nor the energy to do anything else then taking care of it.”';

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

$paragraphs = array_filter(array_map('trim', preg_split('/\n\s*\n/', $introduction)));
?>

<section class="characteristic-depression" aria-label="Depression characteristic">
  <div class="characteristic-depression__inner">
    <div class="characteristic-depression__copy">
      <h2 class="characteristic-depression__title">
        <span class="characteristic-depression__title-main"><?php echo esc_html(strtolower($title)); ?></span>
        <span class="characteristic-depression__title-overlap">monster</span>
      </h2>

      <div class="characteristic-depression__text">
        <?php foreach ($paragraphs as $paragraph): ?>
          <p><?php echo nl2br(esc_html($paragraph)); ?></p>
        <?php endforeach; ?>

        <?php if ($quote): ?>
          <blockquote><?php echo esc_html($quote); ?></blockquote>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($image_id || $image_url): ?>
      <figure class="characteristic-depression__illustration">
        <?php if ($image_id): ?>
          <?php echo wp_get_attachment_image($image_id, 'full', false, [
            'class' => 'characteristic-depression__image',
            'loading' => 'lazy',
            'decoding' => 'async',
            'alt' => $image_alt,
          ]); ?>
        <?php else: ?>
          <img class="characteristic-depression__image" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" decoding="async">
        <?php endif; ?>
      </figure>
    <?php endif; ?>
  </div>
</section>
