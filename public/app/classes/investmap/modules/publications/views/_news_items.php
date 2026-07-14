<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Page $page
 * @var \vakata\collection\Collection<int,\schema\NewsEntity> $news
 * @var \webpublic\components\Pagination $pagination
 */

use investmap\utility\Helper;

?>
<?php
    $params = $pagination->getParams();
    $path = ltrim($pagination->getPath(), '/');
?>
<div class="row ">
    <?php foreach ($news as $v) : ?>
        <div class="col-md-4 col-xl-3">
            <a href="<?= $this->e($url($page->language()->code() . '/news/' . (string)$v->news)) ?>" 
                class="news-card news-card--news">
                <div class="news-card__data">
                    <p class="news-card__meta">
                        <span><?= $this->e($intl->date('j M Y', strtotime($v->fordate) ?: null)); ?></span>
                    </p>
                    <h3 class="news-card__title">
                        <?= $this->e($v->title) ?>
                    </h3>
                    <p class="news-card__excerpt">
                        <?= $this->e(Helper::shortContent($v->content, 20)) . "..."; ?>
                    </p>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php if ($pagination->hasNext()) : ?>
<div class="row mt-5">
    <div class="mx-auto col-md-6 col-lg-4 col-xl-3">
        <button class="w-100 btn-transparent load-more-news" 
            data-url="<?= $this->e($url($path, array_merge($params, [ 'p' => $pagination->getNext()]))); ?>">
            <?= $this->e($intl('publications.news.show_more_news')); ?>
        </button>
    </div>
</div>
<?php endif; ?>
