<?php
/**
 * @var \vakata\views\View $this;
 * @var \vakata\intl\Intl $intl;
 * @var \vakata\http\Uri $url;
 * @var \webpublic\components\Menu $menu
 */
?>
<?php $max = count($menu) - 1; ?>
<nav aria-label="breadcrumbs">
    <ol class="breadcrumbs">
        <?php foreach ($menu as $k => $item) : ?>
            <?php if ($max == $k) : ?>
                <li class="breadcrumbs__item active" aria-current="page"><?= $this->e($item->text()) ?></li>
            <?php else : ?>
            <li class="breadcrumbs__item">
                <a href="<?= $this->e(strlen(trim($item->url())) && $item->url() !== '#'
                    ? $url($item->url()) : '') ?>">
                    <?= $this->e($item->text()) ?>
                </a>
            </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>
