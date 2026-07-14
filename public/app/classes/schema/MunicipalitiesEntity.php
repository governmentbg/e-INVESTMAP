<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $municipality
 * @property int $region
 * @property string $name_bg
 * @property string $name_en
 * @property RegionsEntity $region_regions
 * @property \vakata\collection\Collection<int,CitiesEntity> $cities
 */
class MunicipalitiesEntity extends Entity
{
}
