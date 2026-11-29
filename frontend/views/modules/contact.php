<?php
$data = $args['data'];
js_log($data);

$lead    = $data['lead'] ?? '';
$name    = $data['name'] ?? '';
$email   = $data['email'] ?? '';
$image   = $data['image'] ?? null;
$socials = get_globals_socials();
?>

<section data-module="contact">
    <div class="contact-inner">
        <h1 class="contact-title"><?= esc_html(get_the_title()); ?></h1>

        <div class="contact-info">
            <?php if ($lead) : ?>
                <p class="contact-lead"><?= esc_html($lead); ?></p>
            <?php endif; ?>

            <div class="contact-details">
                <?php if ($name) : ?>
                    <strong><?= esc_html($name); ?></strong><br>
                <?php endif; ?>
                <?php if ($email) : ?>
                    <a href="mailto:<?= esc_attr($email); ?>"><?= esc_html($email); ?></a>
                <?php endif; ?>
            </div>

            <?php if (!empty($socials)) : ?>
                <div class="contact-socials">
                    <?php foreach ($socials as $item) : ?>
                        <a class="contact-social-item" href="<?= esc_url($item['link']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Link zu <?= esc_attr($item['title']); ?>">
                            <img class="contact-social-icon" src="<?= esc_url($item['icon']['src']); ?>" alt="<?= esc_attr($item['icon']['alt'] ?: $item['title']); ?>">
                            <?php if (!empty($item['title'])) : ?>
                                <span class="contact-social-handle">
                                    <span><?= esc_html($item['title']); ?></span>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="contact-visual">
        <?php if (!empty($image['src'])) : ?>
            <img class="contact-mountain" src="<?= esc_url($image['src']); ?>" alt="<?= esc_attr($image['alt'] ?? ''); ?>">
        <?php endif; ?>
    </div>
</section>