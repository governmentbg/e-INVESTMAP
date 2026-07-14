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
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var string $cspNonce
 */
?>
<?php
$lang = $page->language()->code();
$hasCenter = $publications->type == $config('PUBLICATIONS_TYPE_CENTER');

$this->layout(
    'investmap::html',
    [
        'title' => $publications->{'name_' . $lang} . ' / ' . $page->title(),
        'meta'  => $page->getMeta(),
        'clss'  => $page->getSetting('clss'),
        'page'  => $page
    ]
);

?>
<main class="page page--<?= $this->e($publications->cardClass()) ?>">
    <div class="page-header">
        <div class="container">
            <?= $this->insert('investmap::_breadcrumbs', ['menu' => $page->breadcrumb()]); ?>
            <h2 class="page-title"><?= $this->e($publications->{'name_' . $lang}) ?></h2>
            <?php if ($publications->status === $config('NOMENC_STATUS_ARCHIVED')) : ?>
            <h3 class="u-title"><?= $this->e($intl('publications.archived_message')) ?></h3>
            <?php endif; ?>
            <?php if ($hasCenter) : ?>
            <hgroup>
                <p class="u-label"><?= $intl('publications.partner_technological_center'); ?></p>
                <h3 class="u-title">
                    <?= $this->e($publications->centers?->{'name_' . $lang}) ?>
                </h3>
            </hgroup>
            <?php else : ?>
            <div class="row">
                <ul class="bordered-grid__list">
                    <li class="bordered-grid__item">
                        <hgroup>
                            <p class="u-label"><?= $this->e($intl('publications.area')); ?></p>
                            <h3 class="u-title">
                                <?= $this->e((string)$publications->area) . ' '
                                . $this->e($intl('publications.area_measure')) ?>
                                </h3>
                        </hgroup>
                    </li>
                    <li class="bordered-grid__item">
                        <hgroup>
                            <p class="u-label"><?= $this->e($intl('publications.free')); ?></p>
                            <h3 class="u-title">
                                <?= $this->e((string)$publications->free) . ' '
                                . $this->e($intl('publications.area_measure')) ?>
                            </h3>
                        </hgroup>
                    </li>
                    <li class="bordered-grid__item">
                        <hgroup>
                            <p class="u-label"><?= $this->e($intl('publications.year')); ?></p>
                            <h3 class="u-title"><?= $this->e((string)$publications->year) ?></h3>
                        </hgroup>
                    </li>
                    <li class="bordered-grid__item">
                        <hgroup>
                            <p class="u-label"><?= $this->e($intl('publications.category')); ?></p>
                            <h3 class="u-title"><?= $this->e($publications->{'category_' . $lang} ?? "") ?></h3>
                        </hgroup>
                    </li>
                    <li class="bordered-grid__item">
                        <hgroup>
                            <p class="u-label"><?= $this->e($intl('publications.completion')); ?></p>
                            <h3 class="u-title">
                                <?= $this->e($publications->nomenc_completions->{'name_' . $lang} ?? "") ?>
                            </h3>
                        </hgroup>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <div class="container">
        <div class="page-media">
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="page-carousel carousel-mini">
                        <?php if ($publications->images()) : ?>
                        <div class="carousel-mini-slides">
                            <?php foreach ($publications->images() as $image) : ?>
                                <div class="carousel-mini-item carousel-mini-item-invisible">
                                    <img src="<?= $this->e($upload($image, 648, 432)) ?>" />
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <nav class="carousel-mini-nav"></nav>
                        <?php else : ?>
                            <?php if ($publications->image()) : ?>
                            <img src="<?= $this->e($upload($publications->image(), 648, 432)) ?>" />
                            <?php endif ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="map-wrapper">
                        <div id="map" class="map"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-6">
                    <?= $publications->{'description_' . $lang . '_html'} ?>
                </div>
                <div class="col-md-6">
                    <div class="page-meta">
                        <?php if ($publications->tech) : ?>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.center_type')) ?></h3>
                            <p class="u-title"><?= $this->e($publications->centers?->{'name_' . $lang}) ?></p>
                        </div>
                        <?php endif; ?>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.regions')) ?></h3>
                            <p class="u-title">
                                <?= $this->e(
                                    $publications->cities?->municipalities?->region_regions->{'name_' . $lang} ?? ""
                                ); ?>
                            </p>
                        </div>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.municipalities')) ?></h3>
                            <p class="u-title">
                                <?= $this->e($publications->cities?->municipalities->{'name_' . $lang} ?? "") ?>
                            </p>
                        </div>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.cities')) ?></h3>
                            <p class="u-title">
                               <?= $this->e($publications->cities->{'name_' . $lang} ?? "") ?>
                            </p>
                        </div>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.address')) ?></h3>
                            <p class="u-title">
                               <?= $this->e($publications->{'address_' . $lang}) ?>
                            </p>
                        </div>
                        <?php if (!$hasCenter) : ?>
                            <?php if (count($publications->cadnum())) : ?>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $intl('publications.cadastral_identifiers') ?></h3>
                                <?php foreach ($publications->cadnum() as $v) : ?>
                                <p class="u-title">
                                    <?=$this->e($v['num']) ?> 
                                    <a href="<?= $config('CADASTRE_LINK') . $this->e($v['num']) ?>" 
                                        class="more-link" target="_blank">
                                        <?= $this->e($intl('publications.link_to_cadastre')) ?>
                                    </a>
                                </p>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.activities')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e($publications->{'activities_' . $lang}) ?>
                                </p>
                            </div>
                            <?php if ($publications->{'price_' . $lang}) : ?>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.price')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e((string) $publications->{'price_' . $lang}) ?>
                                </p>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($publications->{'rent_' . $lang})) : ?>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.rent')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e($publications->{'rent_' . $lang}) ?>
                                </p>
                            </div>
                            <?php endif; ?>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.owner')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e($publications->{'owner_' . $lang}) ?>
                                </p>
                            </div>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.ownership')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e($publications->nomenc_ownerships->{'name_' . $lang}) ?>
                                </p>
                            </div>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.ownership_company')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e($publications->nomenc_ownerships_company->{'name_' . $lang} ?? "") ?>
                                </p>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($publications->{'site_' . $lang})) : ?>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.site')) ?></h3>
                            <p class="u-title">
                                <a href="<?= $this->e($publications->{'site_' . $lang}) ?>" target="_blank">
                                    <?= $this->e($publications->{'site_' . $lang}) ?>
                                </a>
                            </p>
                        </div>
                        <?php endif; ?>
                        <?php if ($hasCenter && property_exists($publications, 'email')) : ?>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.email')) ?></h3>
                            <p class="u-title">
                               <a href="mailto:<?= $this->e($publications->email) ?>" target="_blank">
                                    <?= $this->e($publications->email) ?>
                                </a>
                            </p>
                        </div>
                        <?php endif; ?>
                        <?php if (count($publications->contacts($lang))) : ?>
                        <div class="page-meta__item">
                            <h3 class="u-label"><?= $this->e($intl('publications.contacts')) ?></h3>
                            <div class="row g-3">
                                <?php foreach ($publications->contacts($lang) as $contact) : ?>
                                <div class="col-lg-6">
                                    <p class="u-title"><?= $this->e($contact['name'] ?? "") ?></p>
                                    <p><?= $this->e($contact['position'] ?? '') ?></p>
                                    <a href="tel:<?= $this->e($contact['phone'] ?? '') ?>">
                                        <?= $this->e($contact['phone'] ?? "") ?>
                                    </a>
                                    <a href="mailto:<?= $this->e($contact['mail'] ?? '') ?>">
                                        <?= $this->e($contact['mail'] ?? "") ?>
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (
                        $publications->type == $config('PUBLICATIONS_TYPE_PROPERTY')
                            && !empty($publications->{'investors_' . $lang})
) :
    ?>
                            <div class="page-meta__item">
                                <h3 class="u-label"><?= $this->e($intl('publications.investors')) ?></h3>
                                <p class="u-title">
                                    <?= $this->e($publications->{'investors_' . $lang}) ?>
                                </p>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="page-section">
            <div class="page-accordion page-accordion--secondary" id="accordion1">
                <?php if ($hasCenter) : ?> 
                    <?php if (count($publications->equipment())) : ?>
                    <div class="page-accordion__item">
                        <h2 class="page-accordion__title">
                            <button class="collapsed" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#pageAccordion1" aria-expanded="false" aria-controls="pageAccordion1">
                            <?= $intl('publications.equipment'); ?>
                        </button>
                        </h2>
                        <div id="pageAccordion1" class="collapse" data-bs-parent="#accordion1">
                            <div class="page-accordion__body">
                                <?php foreach ($publications->equipment() as $v) : ?>
                                    <p>
                                        <strong><?= $this->e($v['name_' . $lang]) ?> </strong><br />
                                        <?= $this->e($v['description_' . $lang]) ?>
                                    </p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif ?>
                <?php else : ?>
                    <?= $this->insert('publications::_not_center', [
                        'publications' => $publications,
                        'page' => $page
                        ]);
                    ?>
                <?php endif; ?>
                
            </div>
        </div>

        <?= $this->insert('publications::_attachments', ['publications' => $publications, 'page' => $page]); ?>

        <?php if ($publications->news->count()) : ?>
            <?= $this->insert('publications::_news', [
                'publications' => $publications,
                'page' => $page, 'turl' => $turl
                ]);
            ?>
        <?php endif; ?>

        <h3 class="u-label my-3">
            <?= $this->e($intl('publications.last_updated', [ $publications->lastUpdated() ])) ?>
        </h3>
    </div>

    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <?= $this->insert('investmap::newsletter'); ?>
</main>

<script nonce="<?= $this->e($cspNonce) ?>">
    var lat = '<?= $this->e($publications->latlon()['lat'] ?? '')?>';
    var lng = '<?= $this->e($publications->latlon()['lon'] ?? '')?>';
    var map = L.map('map', {
        center: [lat, lng],
        zoom: 13,
        zoomControl: true,
        attributionControl: false,
        dragging: false,
        boxZoom: false,
        scrollWheelZoom: false
    });

    map.createPane('base');
    map.getPane('base').style.zIndex = 200;           // над плочките (tilePane ~200, overlayPane ~400)
    map.getPane('base').style.filter = 'saturate(0.7)';

    if (!map.attributionControl) {
        L.control.attribution({ prefix: false }).addTo(map);
    } else {
        map.attributionControl.setPrefix(false);
    }

    const MAP_ID = document.documentElement.lang === 'en' 
        ? '<?= $config('EN_MAP_ID') ?>' : '<?= $config('BG_MAP_ID') ?>';

    const mtLayer = L.maptiler.maptilerLayer({
        apiKey: "<?= $config('MAPTILER_KEY') ?>",
        style: MAP_ID, //optional
        pane: 'base'
    }).addTo(map);

    // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    //     attribution: '&copy; OpenStreetMap contributors',
    // }).addTo(map);

    var marker = L.marker([ lat, lng ],
        {
            zIndexOffset: 100,
            icon: L.divIcon({
                className: 'custom-marker custom-marker-'+<?= $publications->type ?>,
                html: '<div class="marker-inner"></div>',
            })
        }
    ).addTo(map);
</script>
