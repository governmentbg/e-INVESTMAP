<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\files\File;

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
    public function image(): ?File
    {
        return $this->uploads->file();
    }
}
