<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $ownership
 * @property ?string $name_en
 * @property ?string $name_bg
 * @property \vakata\collection\Collection<int,PublicationsEntity> $publications
 * @property \vakata\collection\Collection<int,PublicationsPubEntity> $publications_pub
 */
class NomencOwnershipsCompanyEntity extends Entity
{
}
