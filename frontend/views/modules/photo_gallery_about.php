<?php
$data = $args['data'];
js_log($data);

$title    = $data['title'] ?? '';
$images   = $data['images'] ?? [];
$lightbox = !empty($data['lightbox']);

if (empty($images)) {
    return;
}

$start_index = count($images) >= 5 ? 2 : (count($images) >= 3 ? 1 : 0);
?>

<section
    data-module="photo_gallery_about"
    data-start-index="<?= esc_attr($start_index); ?>"
    <?= $lightbox ? 'data-lightbox="true"' : ''; ?>
>
    <div class="photo-gallery-inner">
        <?php if ($title) : ?>
            <h2 class="photo-gallery-title"><?= esc_html($title); ?></h2>
        <?php endif; ?>

        <div class="photo-gallery-stage-wrap">
            <button type="button" class="photo-gallery-arrow photo-gallery-prev" aria-label="Vorheriges Bild">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>

            <div class="photo-gallery-stage" tabindex="0" aria-label="3D-Bildergalerie">
                <?php foreach ($images as $index => $image) : ?>
                    <div class="photo-gallery-item" data-index="<?= esc_attr($index); ?>">
                        <img
                            class="photo-gallery-image"
                            src="<?= esc_url($image['src']); ?>"
                            data-full-src="<?= esc_url($image['full_src'] ?? $image['src']); ?>"
                            alt="<?= esc_attr($image['alt'] ?? 'Galeriebild ' . ($index + 1)); ?>"
                            draggable="false"
                        >
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" class="photo-gallery-arrow photo-gallery-next" aria-label="Nächstes Bild">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    </div>

    <?php if ($lightbox) : ?>
        <div class="photo-lightbox" aria-hidden="true" role="dialog" aria-label="Vollbildansicht">
            <button type="button" class="photo-lightbox-close" aria-label="Vollbild schliessen">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <button type="button" class="photo-lightbox-arrow photo-lightbox-prev" aria-label="Vorheriges Foto">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>

            <div class="photo-lightbox-content">
                <img class="photo-lightbox-image" src="" alt="">
                <span class="photo-lightbox-counter"></span>
            </div>

            <button type="button" class="photo-lightbox-arrow photo-lightbox-next" aria-label="Nächstes Foto">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const getMetrics = () => {
        const isMobile = window.innerWidth <= 680;
        const isTablet = window.innerWidth <= 1100;
        return {
            stepAngle: isMobile ? 35 : (isTablet ? 28 : 25),
            radius: isMobile ? 460 : (isTablet ? 680 : 840)
        };
    };

    document.querySelectorAll('[data-module="photo_gallery_about"]').forEach((gallery) => {
        const items = Array.from(gallery.querySelectorAll('.photo-gallery-item'));
        const prevBtn = gallery.querySelector('.photo-gallery-prev');
        const nextBtn = gallery.querySelector('.photo-gallery-next');
        const stage = gallery.querySelector('.photo-gallery-stage');
        const total = items.length;
        const hasLightbox = gallery.dataset.lightbox === 'true';

        if (!total) return;

        let activeIndex = parseInt(gallery.dataset.startIndex || '0', 10) % total;

        const updatePositions = () => {
            const { stepAngle, radius } = getMetrics();

            items.forEach((item, i) => {
                let diff = (i - activeIndex) % total;
                if (diff > total / 2) diff -= total;
                if (diff < -total / 2) diff += total;

                const absDiff = Math.abs(diff);

                let scale = 0.5;
                if (absDiff === 0) scale = 1.38;
                else if (absDiff === 1) scale = 0.82;
                else if (absDiff === 2) scale = 0.62;

                if (absDiff <= 2) {
                    const angle = diff * stepAngle;
                    item.classList.add('is-visible');
                    item.style.opacity = absDiff === 2 ? '0.88' : '1';
                    item.style.zIndex = String(10 - absDiff);
                    item.style.transform = `translate(-50%, -50%) translateZ(-${radius}px) rotateY(${angle}deg) translateZ(${radius}px) scale(${scale})`;
                } else {
                    const side = diff < 0 ? -3 : 3;
                    const angle = side * stepAngle;
                    item.classList.remove('is-visible');
                    item.style.opacity = '0';
                    item.style.zIndex = '1';
                    item.style.transform = `translate(-50%, -50%) translateZ(-${radius}px) rotateY(${angle}deg) translateZ(${radius}px) scale(${scale})`;
                }
            });
        };

        const goTo = (index) => {
            activeIndex = (index + total) % total;
            updatePositions();
        };

        prevBtn?.addEventListener('click', () => goTo(activeIndex - 1));
        nextBtn?.addEventListener('click', () => goTo(activeIndex + 1));

        stage?.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') goTo(activeIndex - 1);
            if (e.key === 'ArrowRight') goTo(activeIndex + 1);
        });

        let touchStartX = 0;
        stage?.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        stage?.addEventListener('touchend', (e) => {
            const deltaX = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(deltaX) > 40) {
                goTo(deltaX > 0 ? activeIndex - 1 : activeIndex + 1);
            }
        }, { passive: true });

        // -> Lightbox-Logik (nur aktiv, wenn data-lightbox="true")
        if (hasLightbox) {
            const lightbox = gallery.querySelector('.photo-lightbox');
            const lbImg = lightbox?.querySelector('.photo-lightbox-image');
            const lbCounter = lightbox?.querySelector('.photo-lightbox-counter');
            const lbClose = lightbox?.querySelector('.photo-lightbox-close');
            const lbPrev = lightbox?.querySelector('.photo-lightbox-prev');
            const lbNext = lightbox?.querySelector('.photo-lightbox-next');

            let lbIndex = 0;

            const showLightboxImage = (index) => {
                lbIndex = (index + total) % total;
                const imgEl = items[lbIndex].querySelector('.photo-gallery-image');
                if (!imgEl || !lbImg) return;

                lbImg.src = imgEl.dataset.fullSrc || imgEl.src;
                lbImg.alt = imgEl.alt || '';
                if (lbCounter) {
                    lbCounter.textContent = `${lbIndex + 1} / ${total}`;
                }
            };

            const openLightbox = (index) => {
                if (!lightbox) return;
                showLightboxImage(index);
                lightbox.classList.add('is-open');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            };

            const closeLightbox = () => {
                if (!lightbox) return;
                lightbox.classList.remove('is-open');
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            };

            items.forEach((item, index) => {
                const imgEl = item.querySelector('.photo-gallery-image');
                imgEl?.addEventListener('click', () => {
                    if (item.classList.contains('is-visible')) {
                        openLightbox(index);
                    }
                });
            });

            lbClose?.addEventListener('click', closeLightbox);
            lbPrev?.addEventListener('click', (e) => {
                e.stopPropagation();
                showLightboxImage(lbIndex - 1);
            });
            lbNext?.addEventListener('click', (e) => {
                e.stopPropagation();
                showLightboxImage(lbIndex + 1);
            });

            lightbox?.addEventListener('click', (e) => {
                if (e.target === lightbox || e.target.classList.contains('photo-lightbox-content')) {
                    closeLightbox();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (!lightbox?.classList.contains('is-open')) return;
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') showLightboxImage(lbIndex - 1);
                if (e.key === 'ArrowRight') showLightboxImage(lbIndex + 1);
            });
        }

        window.addEventListener('resize', updatePositions);
        updatePositions();
    });
});
</script>