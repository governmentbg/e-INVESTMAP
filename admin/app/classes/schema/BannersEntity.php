<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $banner
 * @property int $img
 * @property ?int $pos
 * @property ?string $link
 * @property string $title_bg
 * @property string $title_en
 * @property UploadsEntity $uploads
 */
class BannersEntity extends Entity
{
}
