<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $publication
 * @property int $img
 * @property ?int $pos
 * @property PublicationsEntity $publications
 * @property UploadsEntity $uploads
 */
class PublicationImagesEntity extends Entity
{
}
