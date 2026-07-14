<?php

/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \schema\BannersEntity $item
 */
?>
<div class="container">
    <div class="banner">
        <div class="row justify-content-center">
            <div class="col-md-8 my-5">
                 <?php if (!empty($item->link)) : ?>
                    <a href="<?= $this->e($item->link) ?>" target="_blank" >
                 <?php else : ?>
                    <span >
                 <?php endif; ?>
                <?php if ($item->image()) : ?>
                    <img src="<?= $this->e($upload($item->image())) ?>" 
                        title="<?= $this->e($item->{'title_' . $page->language()->code()}) ?>" 
                        class="banner__img" />
                <?php endif ?>
                <?php if (!empty($item->link)) : ?>
                    </a>
                <?php else : ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
