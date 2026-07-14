<?php

declare(strict_types=1);

namespace schema;

use investmap\utility\Helper;
use vakata\database\schema\Entity;

/**
 * @property int $type
 * @property ?string $name_en
 * @property ?string $name_bg
 * @property ?int $pos
 * @property \vakata\collection\Collection<int,PublicationsEntity> $publications
 * @property \vakata\collection\Collection<int,PublicationsPubEntity> $publications_pub
 */
class NomencTypesEntity extends Entity
{
    public function cardClass(): string
    {
        $className = Helper::cardClassToTypeMapper();
        return isset($className[$this->type]) ? $className[$this->type] : $className[1];
    }
}
