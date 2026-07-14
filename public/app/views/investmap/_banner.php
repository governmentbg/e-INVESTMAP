<?php

/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 */
?>
<div class="container">
    <div class="banner">
        <div class="row justify-content-center">
            <div class="col-md-8 my-5">
                <a href="https://evroto.bg/" target="_blank">
                    <img src="<?= $asset('assets/images/jpg/banner_' . $page->language()->code() . '.jpg'); ?>" 
                        alt="banner" class="banner__img">
                </a>
            </div>
        </div>
    </div>
</div>
