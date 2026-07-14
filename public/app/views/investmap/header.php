<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\http\Uri $url
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): string $config
 * @var \webpublic\components\Page $page
 *
 */
?>
<header class="header box-shadow">
    <h1 class="visually-hidden"><?= $page->title(); ?></h1>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3">
                <a href="<?= $this->e($url($page->site()->getHomepage($page->language()->lang()) ?
                        $page->site()->getHomepage($page->language()->lang())->url() : '/')) ?>" class="bai-logo">
                    <span class="visually-hidden"><?= $intl('investmap'); ?></span>
                </a>
            </div>
            <div class="col-xl-9">
                <button id="mainNavToggler" class="main-nav__toggler" aria-expanded="false" 
                    aria-controls="mainNav" aria-label="menu button">
                </button>
                <nav id="mainNav" class="main-nav">
                    <ul class="main-nav__list">
                        <?php $max = count($page->menu()) - 3; ?>
                        <?php foreach ($page->menu() as $k => $item) : ?>
                        <li <?= $k == $max ? 'class="main-nav-spacer"' : "" ?>>
                            <a class="main-nav__link"
                                 href="<?= $this->e(strlen(trim($item->url())) && $item->url() !== '#'
                                    ? $url($item->url()) : '') ?>" 
                                    <?= $k >= $max ? 'target="_blank" rel="noreferrer"' : "" ?>>
                                <?= $this->e($item->text()) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>

                        <?php foreach ($page->translations() as $item) : ?>
                            <?php
                                $urls = explode('/', $item->url() ?? "");
                                $lang = reset($urls);
                                $temp = trim($item->url());
                            if (strpos($temp, '/publications')) {
                                $temp .= explode('/publications', (string)$url, 2)[1] ?? '';
                            }
                            ?>
                            <?php if ($lang != $page->language()->code()) : ?>
                        <li>
                            <a class="main-nav__language-toggle" 
                                href="<?= $this->e(strlen($temp) && $temp !== '#' ? $url($temp) : '') ?>">
                                <span class="visually-hidden"><?= $item->text(); ?></span>
                            </a>
                        </li>
                            <?php endif; ?>
                        <?php endforeach ?>
                        <li>
                            <a class="main-nav__login" href="<?= $config('LOGIN_BUTTON_LINK')?>">
                                <?= $this->e($intl('login_button')) ?>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
