<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $region
 * @property string $name_bg
 * @property string $name_en
 * @property \vakata\collection\Collection<int,NsiEntity> $nsi_region
 */
class RegionsEntity extends Entity
{
}
