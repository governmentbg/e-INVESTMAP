<?php
/**
 * @var \vakata\views\View $this
 * @var \webpublic\components\Page $page
 * @var \vakata\http\Request $req
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array $regionsOptions
 * @var array $typesOptions
 * @var array $completionsOptions
 * @var array $ownershipsOptions
 * @var array $municipalitiesOptions
 * @var array $citiesOptions
 * @var boolean $showTitle
 * @var string $lang
 * @var string $cspNonce
 */
?>
<?php $lang = $page->language()->code(); ?>
<form method="GET" action="<?= $this->e($url($lang . '/search')); ?>" class="map-form">
    <button type="button" id="mapMainToggler" class="map-form__main-toggler section-title" 
        aria-expanded="true" aria-controls="mapFormInputs">
        <?php if ($showTitle) : ?>
            <?= $this->e($intl('publications.find_your_investmen_location')) ?>
        <?php endif; ?>
    </button>
    <div id="mapFormInputs" class="map-form__inputs row g-2">
        <div class="col-12 mb-1">
            <label for="keywords"><?= $intl("form.search.keyrowds"); ?></label>
            <input id="keywords" type="text" name="keywords" 
                value="<?= $this->e($req->getQuery('keywords', '', 'string')) ?>"
                placeholder="<?= $this->e($intl('form.search.please_enter')) ?>" />
        </div>

        <div class="col-12">
            <label for="region-field"><?= $this->e($intl("form.search.region")) ?></label>
            <select id="region-field" name="region"  
                data-name-field="municipality" data-empty-text='<?= $this->e($intl('form.search.option.empty')) ?>'>
                <option value=""><?= $this->e($intl('form.search.option.empty')) ?></option>
                <?php foreach ($regionsOptions as $key => $v) :?> 
                    <option value="<?= $key ?>" 
                        <?= $req->getQuery('region', 0, 'int') == $key ? 'selected="selected"' : "" ?>>
                        <?= $this->e($v['name_' . $lang]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <label for="municipality-field"><?= $this->e($intl("form.search.municipality")) ?></label>
            <select id="municipality-field"  name="municipality" 
                data-name-field="city" data-empty-text='<?= $this->e($intl('form.search.option.empty')) ?>'>
                <option value=""><?= $this->e($intl('form.search.option.empty')) ?></option>
            </select>
        </div>
        <div class="col-12">
            <label for="city"><?= $this->e($intl("form.search.city")) ?></label>
            <select id="city" name="city">
                <option value=""><?= $this->e($intl('form.search.option.empty')) ?></option>
            </select>
        </div>
        <div class="col-12">
            <label for="type"><?= $this->e($intl("form.search.object_type")) ?> </label>
            <select id="type" name="type">
                <option value=""><?= $this->e($intl('form.search.option.empty')) ?></option>
                <?php foreach ($typesOptions as $key => $v) :?> 
                    <option value="<?= $key ?>" 
                        <?= $req->getQuery('type', 0, 'int') == $key ? 'selected="selected"' : "" ?>>
                        <?= $this->e($v['name_' . $lang]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="area_from"><?= $this->e($intl("form.search.area")) ?></label>
            <input id="area_from" type="number" name="area_from" 
                placeholder="<?= $this->e($intl('form.search.area.from')) ?>" 
                value="<?= $this->e($req->getQuery('area_from', 0, 'int') ?: '') ?>" />
        </div>
        <div class="col-md-6">
            <label for="area_to"><?= $this->e($intl("form.search.area")) ?></label>
            <input id="area_to" type="number" name="area_to" placeholder="<?= $intl('form.search.area.to')?>" 
                value="<?= $this->e($req->getQuery('area_to', 0, 'int') ?: '') ?>"/>
        </div>

        <div class="col-12">
            <label for="completion"><?= $this->e($intl("form.search.completions")) ?></label>
             <select id="completion" name="completion">
                <option value=""><?= $this->e($intl('form.search.option.empty')) ?></option>
                <?php foreach ($completionsOptions as $key => $v) :?> 
                    <option value="<?= $key ?>" 
                        <?= $req->getQuery('completion', 0, 'int') == $key ? 'selected="selected"' : "" ?>>
                        <?= $this->e($v['name_' . $lang]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <label for="ownership"><?= $this->e($intl("form.search.ownership")) ?></label>
            <select id="ownership" name="ownership">
                <option value=""><?= $this->e($intl('form.search.option.empty')) ?></option>
                <?php foreach ($ownershipsOptions as $key => $v) :?> 
                    <option value="<?= $key ?>"
                        <?= $req->getQuery('ownership', 0, 'int') == $key ? 'selected="selected"' : "" ?>>
                        <?= $this->e($v['name_' . $lang]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <button type="button" id="mapFiltersToggler" class="map-form__filters-toggler section-title" 
                aria-expanded="false" aria-controls="hiddenFilters"><?= $this->e($intl('additional.filters')) ?>
            </button>
            <div id="hiddenFilters" class="hidden-filters">
                <fieldset>
                    <div class="row">
                        <div class="col-12">
                            <input id="elementID-1" type="checkbox" name="electricity" 
                                value="1" <?= $req->getQuery('electricity', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-1"><?= $this->e($intl("form.search.electricity")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-2" type="checkbox" name="water" 
                                value="1" <?= $req->getQuery('water', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-2"><?= $this->e($intl("form.search.water")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-3" type="checkbox" name="sewage" 
                                value="1" <?= $req->getQuery('sewage', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-3"><?= $this->e($intl("form.search.sewage")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-4" type="checkbox" name="gas" 
                                value="1" <?= $req->getQuery('gas', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-4"><?= $this->e($intl("form.search.gas")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-5" type="checkbox" name="greenfield" 
                                value="1" <?= $req->getQuery('greenfield', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-5"><?= $this->e($intl("form.search.greenfield")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-6" type="checkbox" name="certificates" 
                                value="1" <?= $req->getQuery('certificates', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-6"><?= $this->e($intl("form.search.certificates")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-7" type="checkbox" name="renewable" 
                                value="1" <?= $req->getQuery('renewable', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-7"><?= $this->e($intl("form.search.renewable")) ?></label>
                        </div>
                        <div class="col-12">
                            <input id="elementID-8" type="checkbox"  name="waste" 
                                value="1" <?= $req->getQuery('waste', 0, 'int') ? 'checked="checked"' : "" ?>>
                            <label for="elementID-8"><?= $this->e($intl("form.search.waste")) ?></label>
                        </div>
                    </div>

                </fieldset>
            </div>
        </div>
        <div class="col-12">
            <button class="w-100" type="submit"><?= $this->e($intl('form.search.search_button')) ?></button>
        </div>
    </div>
</form>

<script nonce="<?= $this->e($cspNonce) ?>">
    var municipalitiesOptions = <?= json_encode($municipalitiesOptions) ?>;
    var citiesOptions = <?= json_encode($citiesOptions, JSON_UNESCAPED_UNICODE) ?>;
    var mSelected = '<?= $req->getQuery('municipality', 0, 'int') ?>';
    var cSelected = '<?= $req->getQuery('city', 0, 'int') ?>';
</script>
