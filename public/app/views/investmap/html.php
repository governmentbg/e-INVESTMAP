<?php
/**
 * @var \vakata\views\View $this
 * @var ?string $type
 * @var ?string $path
 * @var ?string $title
 * @var ?string $clss
 * @var ?string $image
 * @var ?array<string,string> $meta
 * @var \vakata\http\Uri $url
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var \vakata\intl\Intl $intl
 * @var \webpublic\components\Page $page
 */
?>
<?php
    $title = ($title ?? '') . (!empty($intl('site.title')) ? ' - ' . $intl('site.title') : "");
?>
<!DOCTYPE html>
<html lang="<?= $this->e($intl('_locale.code.short')) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($title) ?></title>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $this->e($url('apple-touch-icon.png')) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $this->e($url('favicon-32x32.png')) ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $this->e($url('favicon-16x16.png')) ?>">
    <link rel="manifest" href="<?= $this->e($url('site.webmanifest')) ?>">

    <meta name="author" content="<?= $this->e($intl('site.author')); ?>" />
    <meta name="robots" content="index,follow">

    <meta name="title" content="<?= $this->e($title) ?>" />
    <meta name="keywords" content="<?= $this->e($intl('site.keywords')); ?>" />
    <meta name="description" content="<?= $this->e($intl('site.description')); ?>" />

    <meta name="twitter:domain" content="<?= $this->e($url->getHost()) ?>" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="<?= $this->e($title) ?>" />
    <meta name="twitter:url" content="<?= $this->e($meta['og:url'] ?? $path ?? $url->self(true)) ?>" />
    <meta name="twitter:description" content="<?= $this->e($intl('site.description')); ?>" />
    <meta name="twitter:image" content="<?= $this->e($meta['og:image'] ?? $asset('assets/ogimage.jpg', [], true)) ?>" />

    <meta property="og:site_name" content="<?= $this->e($intl('site.name')); ?>" />
    <meta property="og:locale" content="<?= $this->e($intl('_locale.code.long')) ?>" />
    <meta property="og:type"   content="<?= $this->e($meta['og:type'] ?? $type ?? 'website') ?>" />
    <meta property="og:title"  content="<?= $this->e($meta['og:title'] ?? $title) ?>" />
    <meta property="og:url"    content="<?= $this->e($meta['og:url'] ?? $path ?? $url->self(true)) ?>" />
    <meta property="og:image"  content="<?= $this->e($meta['og:image'] ?? $asset('assets/ogimage.jpg', [], true)) ?>" />
    <?php if (isset($meta)) : ?>
        <?php foreach ($meta as $tag => $value) : ?>
            <?php if (!in_array($tag, [ 'og:locale', 'og:type', 'og:title', 'og:url', 'og:image' ]) && $tag) : ?>
                <meta property="<?= $this->e($tag) ?>" content="<?= $this->e($value) ?>" />
            <?php endif ?>
        <?php endforeach ?>
    <?php endif ?>

    <link rel="stylesheet" href="<?= $asset('assets/css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/css/main.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/carousel-mini/carousel-mini.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/css/secondary.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/accessibility/accessibility.css') ?>" />
    <link rel="stylesheet" href="<?= $asset('assets/scripts/leaflet/leaflet.css') ?>">
    <link rel="stylesheet" href="<?= $asset('assets/scripts/Leaflet.markercluster/MarkerCluster.css') ?>">
    <link rel="stylesheet" href="<?= $asset('assets/scripts/Leaflet.markercluster/MarkerCluster.Default.css') ?>">
    <script src="<?= $asset('assets/scripts/jquery-3.7.1.min.js') ?>"></script>
    <script src="<?= $asset('assets/scripts/leaflet/leaflet.js') ?>"></script>
    <script src="<?= $asset('assets/scripts/Leaflet.markercluster/leaflet.markercluster-src.js') ?>"></script>
    <link rel="stylesheet" href="<?= $asset('assets/scripts/leaflet-maptiler/maptiler-sdk.css') ?>" />
    <script src="<?= $asset('assets/scripts/leaflet-maptiler/maptiler-sdk.umd.min.js') ?>"></script>
    <script src="<?= $asset('assets/scripts/leaflet-maptiler/leaflet-maptilersdk.umd.min.js') ?>"></script>

    <?= $this->section('head'); ?>
    <!-- Matomo -->
<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="//track.uslugi.io/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '62']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->
</head>
<body class="<?= $this->e($clss ?? '') ?>">
<?= $this->insert('investmap::header', ['page' => $page]); ?>
<?= $this->section('content'); ?>
<?= $this->insert('investmap::footer', ['page' => $page]); ?>
<script src="<?= $asset('assets/scripts/bootstrap.bundle.min.js') ?>" defer></script>
<script src="<?= $asset('assets/carousel-mini/carousel-mini.js') ?>" defer></script>
<script src="<?= $asset('assets/accessibility/accessibility.js') ?>" defer></script>
<script src="<?= $asset('assets/scripts/index.js') ?>" defer></script>
<script src="<?= $asset('assets/scripts/script.js') ?>" defer></script>
<script src="<?= $asset('assets/scripts/banner-carousel.js') ?>"></script>
</body>
</html>
