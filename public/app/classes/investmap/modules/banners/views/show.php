<?php

/**
 * @var \vakata\views\View $this
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\http\Uri $url
 * @var \vakata\intl\Intl $intl
 * @var \webpublic\components\Page $page
 * @var \vakata\collection\Collection<int,\schema\BannersEntity> $items
 * @var string $title
 */
?>

<section class="partners">
    <div class="container">
        <div class="banner-widget">
            <?php if (!empty($title)) : ?>
            <h2 class="title-wide"><?= $this->e($title) ?></h2>
            <?php endif; ?>

            <div class="banner-carousel__container">
                <button class="banner-carousel__prev" id="carouselPrevBtn" aria-label="Previous"></button>
                <div class="banner-carousel banner-widget">
                    <div class="banner-carousel__track">
                        <?php foreach ($items as $item) : ?>
                            <div class="banner-carousel__item">
                            <?php if (!empty($item->link)) : ?>
                                <a href="<?= $this->e($item->link) ?>" target="_blank" class="partner">
                            <?php else : ?>
                                <span class="partner">
                            <?php endif; ?>
                            <?php if ($item->image()) : ?>
                                <div class="partner__img">
                                    <img src="<?= $this->e($upload($item->image())) ?>" 
                                        title="<?= $this->e($item->{'title_' . $page->language()->code()}) ?>" />
                                </div>
                                <small class="partner__title">
                                    <?= $this->e($item->{'title_' . $page->language()->code()}) ?>
                                </small>
                            <?php endif ?>
                            <?php if (!empty($item->link)) : ?>
                                </a>
                            <?php else : ?>
                                </span>
                            <?php endif; ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <button class="banner-carousel__next" id="carouselNextBtn" aria-label="Next"></button>
            </div>
        </div>
    </div>
</section>
