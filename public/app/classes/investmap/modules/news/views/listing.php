<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var \webpublic\components\Pagination $pagination
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\NewsEntity> $news
 */
?>
<?php
$this->layout(
    'investmap::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss'), 'page' => $page ]
);
?>

<h1><?= $this->e($intl($page->site()->name())) ?></h1>
<hr />
<hr />

<hr />
BREADCRUMB
<?= $this->insert('webpublic::_menu', [ 'menu' => $page->breadcrumb() ]) ?>


<h2>CONTENT</h2>
<h3>before</h3>
<?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
    <?= $widget->render() ?>
<?php endforeach ?>

<?php foreach ($news as $item) : ?>
    <p>
        <a href="<?= $this->e($turl((string)$item->news)) ?>">
            <strong><?= $this->e($item->title) ?></strong>
        </a>
    </p>
    <p><small><?= $this->e($item->fordate) ?></small></p>
    <?php if ($item->file()) : ?>
        <img src="<?= $this->e($upload($item->file(), 200, 100)) ?>" />
    <?php endif ?>
<?php endforeach ?>

<p>PAGING:</p>
<?= $this->insert('webpublic::_pagination', [ 'pagination' => $pagination ]) ?>

<h3>after</h3>
<?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
    <?= $widget->render() ?>
<?php endforeach ?>
