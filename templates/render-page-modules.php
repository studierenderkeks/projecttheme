<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

// Module aus dem Figma-Design sind seitenbreit: kein Bootstrap-Container (statt 100vw, das den Scrollbalken
// mitzählt) und standardmäßig kein Bootstrap-Padding, da sie ihre Abstände selbst mitbringen
$full_width_modules = ['visit_village', 'meet_monsters', 'box_both', 'questions_box', 'village',
  'monster_characteristic', 'monster_profile', 'impressum', 'privacy_policy'];

while (have_rows('page_modules')) : the_row();

  $is_full_width = in_array(get_row_layout(), $full_width_modules, true);
  $default_padding_y = $is_full_width ? 'py-0' : 'py-5';

  // Section-Optionen
  $opts = [
    'name'       => get_row_layout(),
    'container'  => $is_full_width ? 'none' : (get_sub_field('container') ?: 'container-lg'),
    'padding_y'  => get_sub_field('padding_y') ?: $default_padding_y,
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'visit_village':
      get_template_part('template-parts/flex/layout', 'visit-village'); break;

    case 'meet_monsters':
      get_template_part('template-parts/flex/layout', 'meet-monsters'); break;

    case 'box_both':
      get_template_part('template-parts/flex/layout', 'box-both'); break;

    case 'questions_box':
      get_template_part('template-parts/flex/layout', 'questions-box'); break;

    case 'village':
      get_template_part('template-parts/flex/layout', 'village'); break;

    case 'about_monster_box':
      get_template_part('template-parts/flex/layout', 'about-monster-box'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'monster_characteristic':
      get_template_part('template-parts/flex/layout', 'monster-characteristic'); break;

    case 'monster_profile':
      get_template_part('template-parts/flex/layout', 'monster-profile'); break;

    // Beide Layouts haben dieselben Felder (title, text) und teilen sich ein Template
    case 'impressum':
    case 'privacy_policy':
      get_template_part('template-parts/flex/layout', 'text-page'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;