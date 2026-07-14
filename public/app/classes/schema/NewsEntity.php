<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $news
 * @property int $lang
 * @property string $fordate
 * @property string $title
 * @property ?int $image
 * @property string $content
 * @property int $hidden
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property ?int $site
 * @property \vakata\collection\Collection<int,TagsEntity> $tags via news_tags
 * @property \vakata\collection\Collection<int,PublicationsEntity> $publications via publication_news
 * @property \vakata\collection\Collection<int,PublicationsPubEntity> $publications_pub via publication_pub_news
 * @property ?UploadsEntity $uploads
 * @property LanguagesEntity $languages
 * @property ?SitesEntity $sites
 * @property \vakata\collection\Collection<int,NewsImagesEntity> $news_images
 */
class NewsEntity extends Entity
{
    public function file(): ?File
    {
        return $this->uploads?->file();
    }

     /**
     * @return array<int,File>
     */
    public function images(): array
    {
        return $this->relatedRows('news_images')
            ->sortBy(function (Entity $a, Entity $b): int {
                return $a->pos <=> $b->pos;
            })
            ->map(function (Entity $i): ?File {
                return $i->uploads?->file();
            })
            ->compact()
            ->toArray();
    }
}
