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

use schema\NsiEntity;
use vakata\collection\Collection;

?>
<?php $lang = $page->language()->code(); ?>

<div class="page-accordion__item">
    <h2 class="page-accordion__title">
        <button class="collapsed" type="button" data-bs-toggle="collapse" 
        data-bs-target="#pageAccordion1" aria-expanded="false" aria-controls="pageAccordion1">
        <?= $this->e($intl('publications.infrastructure_accessibility')); ?>
    </button>
    </h2>
    <div id="pageAccordion1" class="collapse" data-bs-parent="#accordion1">
        <div class="page-accordion__body">
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.electricity')) ?></h3>
                <hgroup>
                    <p class="u-label"><?= $this->e($intl('publications.capacity')) ?></p>
                    <h3 class="u-title-big u-title-icon u-title-icon--electricity">
                        <?= $this->e((string) $publications->electricity) ?> 
                        <span><?= $this->e($intl('publications.electricity_measure')) ?></span>
                    </h3>
                </hgroup>
            </div>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.water')) ?></h3>
                <div class="row">
                    <div class="col-md-2 col-lg-1">
                        <p class="icon icon--<?= $publications->water ? "yes" : "no"?>">
                            <span><?= $this->e($publications->water ? $intl('yes') : $intl('no')) ?></span>
                        </p>
                    </div>

                    <div class="col-md-10 col-lg-11">
                        <?= $this->e($publications->{'water_decription_' . $lang}) ?>
                    </div>
                </div>
            </div>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.sewage')) ?></h3>
                <div class="row">
                    <div class="col-md-2 col-lg-1">
                        <p class="icon icon--<?= $publications->sewage ? "yes" : "no"?>">
                            <span><?= $this->e($publications->sewage ? $intl('yes') : $intl('no')) ?></span>
                    </p>
                    </div>
                    <div class="col-md-10 col-lg-11">
                        <?= $this->e($publications->{'sewage_description_' . $lang}) ?>
                    </div>
                </div>
            </div>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.gas')) ?></h3>
                <div class="row">
                    <div class="col-md-2 col-lg-1">
                        <p class="icon icon--<?= $publications->gas ? "yes" : "no"?>">
                            <span><?= $this->e($publications->gas ? $intl('yes') : $intl('no')) ?></span>
                        </p>
                    </div>
                    <div class="col-md-10 col-lg-11"></div>
                </div>
            </div>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.greenfield')) ?></h3>
                <div class="row">
                    <div class="col-md-2 col-lg-1">
                        <p class="icon icon--<?= $publications->greenfield ? "yes" : "no"?>">
                            <span><?= $this->e($publications->greenfield ? $intl('yes') : $intl('no')) ?></span>
                        </p>
                    </div>
                    <div class="col-md-10 col-lg-11">
                        <?= $this->e($publications->{'greenfield_description_' . $lang} ?? "") ?>
                    </div>
                </div>
            </div>
            <?php if (
                count($publications->highways()) || count($publications->stations())
                || count($publications->ports()) || count($publications->airports())
                || !empty($publications->{'logistics_' . $lang})
) : ?>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.transport')) ?></h3>
                <div class="row g-3">
                                      <?php foreach ($publications->highways() as $v) : ?>
                                            <?php if (!empty($v['name_' . $lang])) : ?>
                    <div class="w-20 col-6 col-md-auto">
                        <hgroup>
                            <p class="u-label"><?=$this->e($v['name_' . $lang]) ?></p>
                            <h3 class="u-title-big u-title-icon u-title-icon--highway">
                                                <?=$this->e($v['distance']) ?>
                                <span><?= $this->e($intl('distance_km')) ?></span>
                            </h3>
                        </hgroup>
                    </div>
                                            <?php endif; ?>
                                      <?php endforeach; ?>
                                      <?php foreach ($publications->stations() as $v) : ?>
                                            <?php if (!empty($v['name_' . $lang])) : ?>
                    <div class="w-20 col-6 col-md-auto">
                        <hgroup>
                            <p class="u-label"><?=$this->e($v['name_' . $lang]) ?></p>
                            <h3 class="u-title-big u-title-icon u-title-icon--trainstation">
                                                <?=$this->e($v['distance']) ?>
                                <span><?= $this->e($intl('distance_km')) ?></span>
                            </h3>
                        </hgroup>
                    </div>
                                            <?php endif; ?>
                                      <?php endforeach; ?>
                                      <?php foreach ($publications->ports() as $v) : ?>
                                            <?php if (!empty($v['name_' . $lang])) : ?>
                        <div class="w-20 col-6 col-md-auto">
                            <hgroup>
                                <p class="u-label"><?=$this->e($v['name_' . $lang]) ?></p>
                                <h3 class="u-title-big u-title-icon u-title-icon--seaport">
                                                <?=$this->e($v['distance']) ?>
                                    <span><?= $this->e($intl('distance_km')) ?></span>
                                </h3>
                            </hgroup>
                        </div>
                                            <?php endif; ?>
                                      <?php endforeach; ?>
                                      <?php foreach ($publications->airports() as $v) : ?>
                                            <?php if (!empty($v['name_' . $lang])) : ?>
                        <div class="w-20 col-6 col-md-auto">
                            <hgroup>
                                <p class="u-label"><?=$this->e($v['name_' . $lang]) ?></p>
                                <h3 class="u-title-big u-title-icon u-title-icon--airport">
                                                <?=$this->e($v['distance']) ?>
                                    <span><?= $this->e($intl('distance_km')) ?></span>
                                </h3>
                            </hgroup>
                        </div>
                                            <?php endif; ?>
                                      <?php endforeach; ?>
                                      <?php if (!empty($publications->{'logistics_' . $lang})) : ?>
                    <div class="data-section">
                        <h3 class="data-section__title"><?= $this->e($intl('publications.logistics')) ?></h3>
                                            <?= $this->e($publications->{'logistics_' . $lang}) ?>
                    </div>
                                      <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="page-accordion__item">
    <h2 class="page-accordion__title">
        <button class="collapsed" type="button" data-bs-toggle="collapse" 
        data-bs-target="#pageAccordion2" aria-expanded="false" aria-controls="pageAccordion2">
        <?= $this->e($intl('publications.regulations_environment')) ?>
    </button>
    </h2>
    <div id="pageAccordion2" class="collapse" data-bs-parent="#accordion1">
        <div class="page-accordion__body">
            <?php foreach (['regulations', 'environment', 'parameters', 'certificates'] as $key) : ?>
                 <?php if (!empty($publications->{$key . '_' . $lang})) : ?>
                <div class="data-section">
                    <h3 class="data-section__title"><?= $this->e($intl('publications.' . $key)) ?></h3>
                        <?= $this->e($publications->{$key . '_' . $lang}) ?>
                </div>
                 <?php endif; ?>
            <?php endforeach; ?>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.renewable')) ?></h3>
                <div class="row">
                    <div class="col-md-2 col-lg-1">
                        <p class="icon icon--<?= $publications->renewable ? 'yes' : 'no' ?>">
                            <span><?= $this->e($publications->renewable ? $intl('yes') : $intl('no')) ?></span>
                        </p>
                    </div>
                    <div class="col-md-10 col-lg-11">
                        <?= $this->e($publications->{'renewable_description_' . $lang}) ?>
                    </div>
                </div>
            </div>
            <?php if (!empty($publications->{'waste_' . $lang})) : ?>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.waste')) ?></h3>
                <?= $this->e($publications->{'waste_' . $lang}) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="page-accordion__item">
    <h2 class="page-accordion__title">
        <button class="collapsed" type="button" data-bs-toggle="collapse" 
        data-bs-target="#pageAccordion3" aria-expanded="false" aria-controls="pageAccordion3">
        <?= $this->e($intl('publications.local_economic_data_workforce')) ?>
    </button>
    </h2>
    <div id="pageAccordion3" class="collapse" data-bs-parent="#accordion1">
        <div class="page-accordion__body">
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.labor_market')) ?></h3>
                <div class="row g-3">
                <?php
                    // $nsi = $publications->cities?->municipalities?->region_regions->nsi_region ?? [];
                    $nsi = $publications->nsidata;

                    $lm = [
                        'population_district' => "",
                        'labor_force' => "",
                        'economic_activity_coefficient' => "%", //percent
                        'employed_persons'  => "",
                        'occupancy_rate' => "%", //percent
                        'unemployed_persons' => "",
                        'unemployment_rate' => "%", //percent
                        'average_annual_salary' => "EUR",//eur
                    ];
                    ?>
                <?php foreach ($nsi as $row) : ?>
                    <?php if (in_array($row->k, array_keys($lm))) : ?>
                    <div class=" col-6 col-md-4 col-lg-3">
                        <hgroup>
                            <p class="u-label"><?= $this->e($intl('publications.labor_market.' . $row->k)) ?></p>
                            <h3 class="u-title-big u-title-icon u-title-icon--person">
                                <?= $this->e($row->v ?? "") ?><span><?= $this->e($lm[$row->k] ?: "") ?></span>
                            </h3>
                            <p class="u-date"><?= $this->e($intl('publications.nsi_updated', [
                                $intl->date('j F Y', strtotime($row->updated ?? "") ?: 0) ])) ?>
                            </p>
                        </hgroup>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
                </div>
            </div>
            <?php foreach ($nsi as $row) : ?>
                <?php if (in_array($row->k, ['availability_of_personnel_' . $lang])) : ?>
                <div class="data-section">
                    <h3 class="data-section__title">
                        <?= $this->e($intl('publications.availability_of_personnel')) ?>
                    </h3>
                    <?= $this->e($row->v ?? "") ?>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php $ei = [
                'higher_education',
                'enrolled_students',
                'graduate_students',
            ];?>
            <?php if (!empty(array_intersect($ei, $publications->nsidataKeys))) : ?>
            <div class="data-section">
                <h3 class="data-section__title"><?= $this->e($intl('publications.educational_institutions')) ?></h3>
                <div class="row">
                    <?php foreach ($nsi as $row) : ?>
                        <?php if (in_array($row->k, $ei)) : ?>
                        <div class=" col-6 col-md-4 col-lg-3">
                            <hgroup>
                                <p class="u-label">
                                    <?= $this->e($intl('publications.educational_institutions.' . $row->k)) ?>
                                </p>
                                <h3 class="u-title-big u-title-icon u-title-icon--uni">
                                    <?= $this->e($row->v ?? "") ?>
                                </h3>
                                <p class="u-date"><?= $this->e($intl('publications.nsi_updated', [
                                    $intl->date('j F Y', strtotime($row->updated ?? "") ?: 0) ])) ?>
                                </p>
                            </hgroup>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            <div class="data-section">
                <div class="row">
                    <div class="col-12 col-lg-6 i-border">
                        <h3 class="i-label"><?= $this->e($intl('publications.source_information')) ;?></h3>
                        <p class="i-data"><?= $this->e($intl('publications.nsi_label')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if (
    !empty($publications->{'services_' . $lang}) || !empty($publications->{'stores_' . $lang})
    || !empty($publications->{'taxes_' . $lang}) || !empty($publications->{'incentives_' . $lang})
) : ?>
<div class="page-accordion__item">
    <h2 class="page-accordion__title">
        <button class="collapsed" type="button" data-bs-toggle="collapse" 
        data-bs-target="#pageAccordion4" aria-expanded="false" aria-controls="pageAccordion4">
        <?= $this->e($intl('publications.local_conditions_incentives')) ?>
    </button>
    </h2>
    <div id="pageAccordion4" class="collapse" data-bs-parent="#accordion1">
        <div class="page-accordion__body">
            <?php foreach (['services', 'stores', 'taxes', 'incentives'] as $key) : ?>
                <?php if (!empty($publications->{$key . '_' . $lang})) : ?>
                <div class="data-section">
                    <h3 class="data-section__title"><?= $this->e($intl('publications.' . $key)) ?></h3>
                    <?= $this->e($publications->{$key . '_' . $lang}) ?>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>
