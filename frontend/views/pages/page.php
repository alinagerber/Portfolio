<main data-page="page">
    <?php
    $modules = carbon_get_the_post_meta('modules');
    if (!empty($modules)) :
        render_modules();
    else :
    ?>
        <section class="legal-page">
            <div class="legal-inner">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <h1 class="legal-title"><?= esc_html(get_the_title()); ?></h1>
                    <div class="legal-content">
                        <?php the_content(); ?>
                    </div>
                <?php endwhile; endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
