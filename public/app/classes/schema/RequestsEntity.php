<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $request
 * @property string $created
 * @property string $id
 * @property string $id_type
 * @property int $usr
 * @property string $egn
 * @property ?string $documents
 * @property int $approved
 * @property ?string $name
 * @property ?string $note
 * @property UsersEntity $users
 */
class RequestsEntity extends Entity
{
}
