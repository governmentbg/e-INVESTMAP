<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $account
 * @property string $created
 * @property string $name
 * @property string $id
 * @property string $id_type
 * @property \vakata\collection\Collection<int,AccountEgnsEntity> $account_egns
 * @property \vakata\collection\Collection<int,PublicationsEntity> $publications
 * @property \vakata\collection\Collection<int,PublicationsPubEntity> $publications_pub
 */
class AccountsEntity extends Entity
{
}
