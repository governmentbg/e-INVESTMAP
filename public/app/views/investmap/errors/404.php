<?php

/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var int $code
 */
?>
<?php
$this->layout(
    'investmap::html',
    ['title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss'), 'page' => $page]
);
?>
<main class="page">
    <div class="container">
        <h1 class="error-title">
            <span class="error-title__type"><?=$code?></span><?= $intl('page.notfound.title'); ?>
        </h1>
        <div class="error-container">
            <p class="fw-bold"><?= $intl('page.notfound.description');?></p>
            <ul>
                <li><?= $intl('page.notfound.description.line1');?></li>
                <li><?= $intl('page.notfound.description.line2');?></li>
                <li><?= $intl('page.notfound.description.line3');?></li>
                <li><?= $intl('page.notfound.description.line4');?></li>
                <li><?= $intl('page.notfound.description.line5');?></li>
            </ul>
            <p class="fw-bold"><?= $intl('page.notfound.choose_menu');?></p>
            <a href="<?= $this->e($url($page->url())); ?>" class="btn btn-primary">
                <?= $intl('go_to_home_btn'); ?>
            </a>
        </div>
    </div>
</main>