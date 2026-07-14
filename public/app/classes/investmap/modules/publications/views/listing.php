<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var \vakata\http\Request $req
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \vakata\http\Uri $turl
 * @var \webpublic\components\Pagination $pagination
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\PublicationsPubEntity> $publications
 * @var array $typesOptions
 * @var array $completionsOptions
 * @var array $ownershipsOptions
 * @var array $regionsOptions
 * @var array $citiesOptions
 * @var array $municipalitiesOptions
 * @var string $lang
 * @var string $cspNonce
 * @var array $searchParams
 */
?>
<?php
$lang = $page->language()->code();

$this->layout(
    'investmap::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss'), 'page' => $page ]
);
?>
<main>
    <div class="page-header">
        <div class="container">
            <?= $this->insert('investmap::_breadcrumbs', ['menu' => $page->breadcrumb()]); ?>
            <h2 class="page-title"><?= $this->e($intl('publications.all_objects')) ?></h2>
        </div>
    </div>

    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="map-wrapper map-wrapper--inside">
                    <div class="map-popup-container">
                        <button id="mapPopupToggler" class="map-popup__toggler" aria-expanded="false" 
                            aria-controls="mapPopup">
                            <?= $this->e($intl('button.see_on_the_map')) ?>
                        </button>
                        <div id="mapPopup" class="map-popup">
                            <button id="mapPopupClose" class="map-popup__close" aria-expanded="false" 
                                aria-controls="mapPopup" aria-label="close map"></button>
                            <div id="map" class="map"></div>

                            <?= $this->insert('investmap::_map_legend', [
                                    'typesOptions' => $typesOptions,
                                    'page'         => $page
                                ]);?>
                        </div>
                    </div>
                    <?= $this->insert('publications::search_form', [
                            'page'               => $page,
                            'typesOptions'       => $typesOptions,
                            'completionsOptions' => $completionsOptions,
                            'ownershipsOptions'  => $ownershipsOptions,
                            'regionsOptions'     => $regionsOptions,
                            'municipalitiesOptions' => $municipalitiesOptions,
                            'citiesOptions'      => $citiesOptions,
                            'showTitle'          => true
                        ]);?>
                </div>

            </div>
            <div class="col-md-8">
                <div class="row g-3">
                    <?php if (!$publications->count()) : ?>
                    <h1><?= $this->e($intl('search.noresult')) ?></h1>
                    <?php endif ?>

                    <?php if ($publications->count()) : ?>
                        <?php foreach ($publications as $item) : ?>
                    <div class="col-md-6 col-xl-4">
                            <?= $this->insert('publications::publication', [
                                        'item' => $item,
                                        'page' => $page
                                    ]);
                            ?>
                    </div>
                        <?php endforeach ?>
                    <div class="col-12">
                        <?= $this->insert('investmap::_pagination', [ 'pagination' => $pagination ]) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <?= $this->insert('investmap::newsletter'); ?>
</main>

<?= $this->insert('publications::_map_scripts', [
    'page'                  => $page,
    'municipalitiesOptions' => $municipalitiesOptions,
    'citiesOptions'         => $citiesOptions,
    'searchParams'          => $searchParams,
]); ?>