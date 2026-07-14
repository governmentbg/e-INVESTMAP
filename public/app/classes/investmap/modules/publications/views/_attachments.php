<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $turl
 * @var \vakata\http\Uri $url
 * @var callable (string): string $config
 * @var \schema\PublicationsPubEntity $publications
 *
 */
?>
<?php if (count($publications->attachments)) : ?>
<div class="page-section">
    <h2 class="section-title"><?= $this->e($intl('publications.attachments')) ?></h2>

    <div class="row g-3">
        <?php foreach ($publications->attachments as $doc) : ?>
            <?php if (!is_null($doc['file'])) : ?>
            <div class="col-md-3">
                <a href="<?= $this->e($url($upload($doc['file']))); ?>" 
                    class="document document--<?= $this->e($doc['ext'] ?? ''); ?>">
                    <div class="document__header">
                        <p class="document__type"><?= $this->e($doc['ext'] ?? '') ?></p>
                        <p class="document__size"><?= $this->e($doc['size'] ?? '') ?></p>
                    </div>
                    <h3 class="document__title"><?= $this->e($doc['name_' . $page->language()->code()]) ?></h3>
                    <p class="document__desctiption">
                        <?= $this->e($doc['description_' . $page->language()->code()] ?? '') ?>
                    </p>
                </a>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
