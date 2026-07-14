<?php

/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var \vakata\intl\Intl $intl
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var array $typesOptions
 */

use investmap\utility\Helper;

?>
<div class="map-legend">
    <button id="mapLegendToggler" class="map-legend__toggler" 
        aria-expanded="true"><?= $intl('form.search.legend'); ?></button>
    <ul class="map-legend__list" id="map_type_filter">
        <?php foreach ($typesOptions as $k => $v) : ?>
            <li>
                <p class="map-legend__item map-legend__item--<?= Helper::typeToCardClass((int)$k); ?>"
                    data-type="<?= $this->e($v['type']) ?>">
                    <?= $v['name_' . $page->language()->code()]; ?>
                </p>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
