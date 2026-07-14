<?php

/**
 * @var \vakata\views\View $this
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\http\Uri $url
 * @var \vakata\intl\Intl $intl
 * @var \webpublic\components\Page $page
 * @var \vakata\collection\Collection<int,\schema\PublicationsPubEntity> $items
 * @var string $title
 */
?>
<?php $slides = array_chunk($items->toArray(), 4, true); ?>
<section class="surface-blue">
    <div class="container">
        <div class="row mb-3">
            <div class="col-auto">
                <h2 class="section-title"><?= $this->e($title); ?></h2>
            </div>
            <div class="ms-auto col-auto">
                <a href="<?= $this->e($url($page->language()->code() . '/publications')) ?>" class="more-link">
                    <?= $this->e($intl('publications.all_objects')) ?>
                </a>
            </div>
        </div>
        <div class="news-card-carousel carousel-mini">
            <div class="carousel-mini-slides">
                <?php foreach ($slides as $key => $slide) : ?>
                    <div class="carousel-mini-item <?= $key != 0 ? "carousel-mini-item-invisible" : ""; ?>">
                        <div class="row g-3">
                            <?php foreach ($slide as $item) : ?>
                                <div class="col-6 col-lg-3">
                                    <?= $this->insert('publications::publication', [
                                        'item' => $item,
                                        'page' => $page
                                        ]);
                                    ?>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <nav class="carousel-mini-nav"></nav>
            <!-- <button class="carousel-mini-prev" aria-label="previous"></button>
                <button class="carousel-mini-next" aria-label="next"></button> -->
        </div>
    </div>
</section>
