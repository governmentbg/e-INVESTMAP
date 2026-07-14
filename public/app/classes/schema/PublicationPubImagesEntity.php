<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $publication
 * @property int $img
 * @property ?int $pos
 * @property PublicationsPubEntity $publications_pub
 * @property UploadsEntity $uploads
 */
class PublicationPubImagesEntity extends Entity
{
}
