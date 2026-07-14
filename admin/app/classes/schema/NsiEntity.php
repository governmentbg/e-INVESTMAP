<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $nsi
 * @property int $region
 * @property ?string $k
 * @property ?string $v
 * @property ?string $updated
 * @property RegionsEntity $region_regions
 */
class NsiEntity extends Entity
{
}
