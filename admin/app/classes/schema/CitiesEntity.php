<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $city
 * @property int $municipality
 * @property string $name_bg
 * @property string $name_en
 * @property MunicipalitiesEntity $municipalities
 * @property \vakata\collection\Collection<int,PublicationsEntity> $publications
 * @property \vakata\collection\Collection<int,PublicationsPubEntity> $publications_pub
 */
class CitiesEntity extends Entity
{
}
