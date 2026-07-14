<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var string $content
 * @var \vakata\intl\Intl $intl
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 */
?>
<?php
$this->layout(
    'investmap::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss'), 'page' => $page ]
);
?>
<main class="page">
    <div class="page-header">
        <div class="container">
            <?= $this->insert('investmap::_breadcrumbs', ['menu' => $page->breadcrumb()]); ?>
            <h2 class="page-title"><?= $this->e($page->title()); ?></h2>
        </div>
    </div>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <div class="container">
        <div class="page-content">
            <?= $content ?>
        </div>
    </div>

    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <?= $this->insert('investmap::newsletter'); ?>
</main>
