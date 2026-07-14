<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var \vakata\http\Request $req
 * @var string $title
 * @var string $subtitle
 * @var string $content
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $turl
 * @var \vakata\http\Uri $url
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var callable (string): string $config
 * @var string $cspNonce
 * @var array $menulist
 * @var string $signup_text
 * @var array $regionsOptions
 * @var array $typesOptions
 * @var array $completionsOptions
 * @var array $ownershipsOptions
 * @var array $municipalitiesOptions
 * @var array $citiesOptions
 */
?>
<?php
$this->layout(
    'investmap::html',
    [ 'title' => $page->title(), 'meta' => $page->getMeta(), 'clss' => $page->getSetting('clss'), 'page' => $page ]
);
?>
<section class="forms">
    <div class="container">
        <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
            <?= $widget->render() ?>
        <?php endforeach ?>

        <h2 class="big-title"><span><?= $this->e($title) ?></span> <?= $this->e($subtitle) ?></h2>
        <p class="forms__leading"><?= ($content) ?></p>
        <nav class="bordered-grid mt-5">
            <ul class="bordered-grid__list">
                <?php foreach ($menulist as $k => $v) : ?>
                <li class="bordered-grid__item">
                    <a href="<?= $this->e($v['link'] ?? "") ?>">
                        <?= $intl('see_all') ?>
                        <h3 class="bordered-grid__link">
                            <?= $this->e($v['name']) ?>
                        </h3>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?= ($signup_text); ?>
    </div>
</section>
<div class="map-wrapper">
    <div id="map" class="map"></div>
    <?= $this->insert('investmap::_search_form', [
            'page'               => $page,
            'typesOptions'       => $typesOptions,
            'completionsOptions' => $completionsOptions,
            'ownershipsOptions'  => $ownershipsOptions,
            'regionsOptions'     => $regionsOptions,
            'municipalitiesOptions' => $municipalitiesOptions,
            'citiesOptions'      => $citiesOptions,
            'showTitle'          => true
        ]); ?>

    <?= $this->insert('investmap::_map_legend', [
        'typesOptions' => $typesOptions,
        'page'         => $page
    ]); ?>
</div>
<main>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>

    <?= $this->insert('investmap::newsletter'); ?>
</main>

<script nonce="<?= $this->e($cspNonce) ?>">
var municipalitiesOptions = <?= json_encode($municipalitiesOptions) ?>;
const AU2_LOCAL = './assets/maplayers/au2.json';
let au2Layer = null; // локален GeoJSON за области

var citiesOptions = <?= json_encode($citiesOptions, JSON_UNESCAPED_UNICODE) ?>;
var mSelected = '<?= $req->getQuery('municipality', 0, 'int') ?>';
var cSelected = '<?= $req->getQuery('city', 0, 'int') ?>';
</script>
<script nonce="<?= $this->e($cspNonce) ?>">
var lat = 42.6940560236877;
var lon = 24.630214808398776;
var loadPublicationsUrl = '<?= $url($page->language()->code() . '/publications?maps=1') ?>';
var map = L.map('map', {
    center: [lat, lon],
    zoom: 8,
    minZoom: 7,
    maxZoom: 14,
    zoomControl: true,
    attributionControl: false,
    scrollWheelZoom: false,
    dragging: false,
    boxZoom: false
});
map.zoomControl.setPosition('topright');

map.createPane('au2');
map.getPane('au2').style.zIndex = 410;           // над плочките (tilePane ~200, overlayPane ~400)
map.getPane('au2').style.pointerEvents = 'none';

map.createPane('base');
map.getPane('base').style.zIndex = 200;           // над плочките (tilePane ~200, overlayPane ~400)
map.getPane('base').style.filter = 'saturate(0.7)';

map.createPane('labels'); map.getPane('labels').style.zIndex = 500;
map.getPane('labels').style.pointerEvents = 'none';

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
}).addTo(map);

// L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
//     attribution: '&copy; OpenStreetMap contributors',
//     transparent: 'true',
//     opacity: 0.7
// }).addTo(map);

var markers = L.markerClusterGroup({
    showCoverageOnHover: false,
    // iconCreateFunction: function(cluster) {
    //     return L.divIcon({ html: '<b>' + cluster.getChildCount() + '</b>' });
    // }
});

markers.on('clustermouseover', function(a) {
    var clusterEl = a.layer._icon;
    if (clusterEl) {
        clusterEl.classList.add('cluster-hover');
    }
});

markers.on('clustermouseout', function(a) {
    var clusterEl = a.layer._icon;
    if (clusterEl) {
        clusterEl.classList.remove('cluster-hover');
    }
});


const customControl = L.Control.extend({
    options: {
        position: 'topright'
    },

    onAdd: function(map) {
        const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');

        container.style.backgroundColor = 'white';
        container.style.padding = '5px';
        container.innerHTML = '<?= $this->e($intl('map.helper.ctrl')) ?><br><?= $this->e($intl('map.helper.shift')) ?>';
        return container;
    }
});

map.addControl(new customControl());

const mapLegendBtnsAll = [...document.querySelectorAll('#map_type_filter .map-legend__item')];
const legend = document.querySelector('.map-legend__list');
mapLegendBtnsAll.forEach(btn => btn.addEventListener('click', (e) => {
    legend.classList.add('clicked');
    if (!e.target.classList.contains('enable')) {
        e.target.classList.add('enable');
    } else {
        mapLegendBtnsAll.forEach(item => (item !== e.target) && item.classList.remove('enable'))
    }

}));

$('#map_type_filter .map-legend__item').click(function() {

    // if ($(this).hasClass('enable')) {
    //     $(this).removeClass('enable');
    // } else {
    //     $(this).addClass('enable');
    // }
    var types = "";
    // $('#map_type_filter .map-legend__item').each(function() {

    //     if (!$(this).hasClass('disable')) {
    //         types += "&type[]=" + $(this).data('type');
    //     }
    // });

    $('#map_type_filter .map-legend__item').each(function() {
        if ($(this).hasClass('enable')) {
            types += "&type[]=" + $(this).data('type');
        }
    });


    if (types == "") {
        markers.clearLayers();
    } else {
        loadPublications(loadPublicationsUrl + types);
    }
});

async function loadPublications(url) {
    const response = await fetch(url);
    const resJson = await response.json();

    markers.clearLayers();

    for (var key in resJson) {
        let p = resJson[key];

        var marker = L.marker(new L.LatLng(p.lat, p.lon), {
            title: p.title,
            icon: L.divIcon({
                className: 'custom-marker custom-marker-' + p.type,
                html: '<div class="marker-inner"></div>',
            })
        });
        marker.bindPopup(
            '<div class="marker-popup">' +
            '<div class="marker-popup__image"> <img src="' + p.image + '" alt=""></div>' +
            '<div class="marker-popup__data">' +
            '<h3 class="marker-popup__title">' + p.title + '</h3>' +
            '<p class="marker-popup__descr">' + p.address + '</p>' +
            '</div>' +
            '</div>'
        );
        markers.addLayer(marker);

        marker.on('mouseover', function(e) {
            this.openPopup();
        });
        marker.on('mouseout', function(e) {
            this.closePopup();
        });
        marker.on('click', function() {
            window.location = p.link;
        });
    }
    map.addLayer(markers);
}

loadPublications(loadPublicationsUrl);

async function init() {
  try {
    const [au2Json] = await Promise.allSettled([
      fetch(AU2_LOCAL).then(r => {
        console.log('AU2 fetch status:', r.status, r.url);
        return r.json();
      }),
    ]);

    const styleAU2 = {
      pane: 'au2',
      renderer: L.canvas({ padding: 0.5 }),
      interactive: false,
      smoothFactor: 1,
      color: '#555',
      weight: 1.2,
      opacity: 0.3,
      fill: true,
      fillColor: '#000',
      fillOpacity: 0.05
    };

    if (au2Json.status === 'fulfilled') {
      console.log('AU2 features:', au2Json.value?.features?.length ?? 'unknown');
      au2Layer = L.geoJSON(au2Json.value, { style: styleAU2 }).addTo(map);
      au2Layer.bringToFront();                             // <— важно върху някои теми
      // ако искаш: setZIndex върху layer container-а
      if (au2Layer.getPane()) au2Layer.getPane().style.zIndex = 450;
    } else {
      console.warn('au2.json не се зареди:', au2Json.reason);
    }
  } catch (err) {
    console.error(err);
  }
}
init();

document.addEventListener('keydown', (e) => {
    if (e.key === 'Control') {
        map.dragging.enable();
    }
    if (e.key === 'Shift') {
        map.scrollWheelZoom.enable();
    }
});

document.addEventListener('keyup', (e) => {
    if (e.key === 'Control') {
        map.dragging.disable();
    }
    if (e.key === 'Shift') {
        map.scrollWheelZoom.disable();
    }
});
</script>