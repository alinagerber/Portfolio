<?php 
$menu = get_menu_by_slug(slug: 'legals');
$socials = get_globals_socials();
?>

<footer data-layout="footer">
    <nav class="nav-container">
        <ul class="nav">
            <?php foreach ($menu as $item) : ?>
                <li class="nav-item">
                    <a target="<?= esc_attr($item['target']); ?>" href="<?= esc_url($item['url']); ?>">
                        <?= esc_html($item['title']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav> 

    <div class="socials">
        <?php foreach ($socials as $item) : ?>
            <a class="social-item" target="_blank" rel="noopener noreferrer" href="<?= esc_url($item['link']); ?>" aria-label="Link zu <?= esc_attr($item['title']); ?>">
                <?php if (!empty($item['title'])) : ?>
                    <span class="social-handle">
                        <span><?= esc_html($item['title']); ?></span>
                    </span>
                <?php endif; ?>
                <img class="social-icon" src="<?= esc_url($item['icon']['src']); ?>" alt="<?= esc_attr($item['icon']['alt'] ?: $item['title']); ?>">
            </a>
        <?php endforeach; ?>
    </div>
</footer>