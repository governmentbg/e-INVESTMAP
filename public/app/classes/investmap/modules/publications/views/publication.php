<?php

/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \schema\PublicationsPubEntity $item
 */

use investmap\modules\publications\PublicationTemplate;

?>
<?php $lang = $page->language()->code(); ?>
<a href="<?= $this->e($url($lang . PublicationTemplate::PUBLICATIONS_SLUG . $item->slugUrl($lang))) ?>" 
    class="news-card news-card--<?= $item->cardClass(); ?>">
    <div class="news-card__thumb">
        <?php if ($item->image()) : ?>
        <img src="<?= $this->e($upload($item->image(), 0, 170)) ?>" alt="<?= $this->e($item->{'name_' . $lang}) ?>"/>
        <?php endif ?>
        <small class="news-card__tag"><?= $this->e($item->nomenc_types->{'name_' . $lang}) ?></small>
    </div>
    <div class="news-card__data">
        <h3 class="news-card__title"><?= $this->e($item->{'name_' . $lang}) ?></h3>
        <?php if (!empty($item->{'owner_' . $lang})) : ?>
        <p class="news-card__excerpt"><?= $this->e($item->{'owner_' . $lang}) ?></p>
        <?php endif; ?>
        <p class="news-card__excerpt"><?= $this->e($item->{'address_' . $lang}) ?></p>
    </div>
    <div class="news-card__footer">
        <div class="row g-2">
            <div class="col-md-6">
                <small class="u-label"><?= $this->e($intl('publications.regions')) ?></small>
                <small class="u-title">
                    <?= $this->e($item->cities?->municipalities?->region_regions->{'name_' . $lang} ?? '') ?>
                </small>
            </div>
            <?php if (!$item->tech) : ?>
            <div class="col-md-6">
                <small class="u-label"><?= $this->e($intl('publications.area')) ?></small>
                <small class="u-title">
                    <?= $this->e((string) $item->area) ?>
                    <?= $this->e($intl('publications.area_measure')) ?>
                </small>
            </div>
            <?php endif ?>
        </div>
    </div>
</a>
