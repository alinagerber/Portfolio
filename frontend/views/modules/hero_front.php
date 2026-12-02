<?php
$data = $args['data'];
js_log($data);

$quote = trim($data['quote'] ?? '');
$chars = preg_split('//u', $quote, -1, PREG_SPLIT_NO_EMPTY);
?>

<section data-module="hero_front">
    <h1 class="hero-title" aria-label="<?= esc_attr($quote); ?>"><?php foreach ($chars as $char) { echo ($char === ' ') ? ' ' : '<span class="hero-letter" aria-hidden="true">' . esc_html($char) . '</span>'; } ?></h1>
    <img class="hero-image" src="<?= $data['image']['src']; ?>" alt="<?= $data['image']['alt']; ?>">
    <img class="paper-divider" src="<?= get_template_directory_uri(); ?>/frontend/assets/images/Paper_Divider.png" alt="Papierstreifen">
</section>