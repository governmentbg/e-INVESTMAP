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
<!DOCTYPE html>
<html lang="<?= $this->e($intl('_locale.code.short')) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$code?></title>
    <link rel="stylesheet" href="<?= $asset('assets/css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/css/main.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/css/secondary.css') ?>" />
</head>
<body>
    <main class="page">
        <div class="container">
            <h1 class="error-title">
                <span class="error-title__type"><?= $this->e((string) $code); ?> </span>
                <?= $this->e($intl("something_broke")); ?>
            </h1>
            <div class="error-container">
                <p class="fw-bold"><?= $intl('page.error.description');?></p>
                <p><?= $intl('page.error.please_try_again_later');?></p>
            </div>
        </div>
    </main>
</body>
</html>