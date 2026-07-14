<?php

/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \schema\NewsEntity $news
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 */

use investmap\modules\publications\PublicationTemplate;

?>
<?php
$this->layout(
    'investmap::html',
    [
        'title' => $this->e($news->title) . ' / ' . $page->title(),
        'meta' => $page->getMeta(),
        'clss' => $page->getSetting('clss'),
        'page' => $page
    ]
);
?>
<?php
    $lang = $page->language()->code();
    $homepage = $page->site()->getHomepage($page->language()->lang());
    $publications = $news->publications_pub->first()[0];
?>
<main class="page page--news">
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="page-header">
                    <nav aria-label="breadcrumbs">
                        <ol class="breadcrumbs">
                            <li class="breadcrumbs__item">
                                <a href="<?= $this->e($url($homepage ? $homepage->url() : '/')) ?>">
                                    <?= $this->e($homepage ?  $homepage->title() : $intl('homepage')); ?>
                                </a>
                            </li>
                            <?php if (isset($publications)) : ?>
                            <li class="breadcrumbs__item active" aria-current="page">
                                <a href="<?= $this->e($url($lang . PublicationTemplate::PUBLICATIONS_SLUG
                                    . $publications->slugUrl($lang)))?>"
                                >
                                    <?= $this->e($publications->{'name_' . $lang}); ?>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ol>
                    </nav>
                    <h1 class="page-title"><?= $this->e($news->title) ?></h1>
                    <p class="page-date"><?= $this->e($intl->date('j M Y', strtotime($news->fordate) ?: null)); ?></p>
                    <div class="social">
                        <h3 class="u-label"><?= $this->e($intl('share'));?></h3>
                        <ul class="social-list">
                            <li><a href="#" class="social-link social-link--facebook">
                                    <span class="visually-hidden">facebook</span></a></li>
                            <li><a href="#" class="social-link social-link--x">
                                    <span class="visually-hidden">x</span></a></li>
                            <li><a href="#" class="social-link social-link--lin">
                                    <span class="visually-hidden">linkedin</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                    <div class="page-media">
                        <div class="page-carousel carousel-mini">
                            <?php if ($news->images()) : ?>
                            <div class="carousel-mini-slides">
                                <?php foreach ($news->images() as $image) : ?>
                                    <div class="carousel-mini-item carousel-mini-item-invisible">
                                        <img src="<?= $this->e($upload($image, 273, 170)) ?>" />
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <nav class="carousel-mini-nav"></nav>
                            <?php else : ?>
                                <?php if ($news->file()) : ?>
                                <img src="<?= $this->e($upload($news->file(), 273, 170)) ?>" />
                                <?php endif ?>
                            <?php endif; ?>
                        </div>
                    </div>

                <div class="page-content">
                    <?= $news->content ?>
                </div>
            </div>
        </div>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <?= $this->insert('investmap::newsletter'); ?>
</main>
