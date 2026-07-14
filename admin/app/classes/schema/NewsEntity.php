<?php

declare(strict_types=1);

namespace schema;

use vakata\collection\Collection;
use vakata\database\schema\Entity;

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
     /**
     * @psalm-suppress all
     * @return array<\vakata\files\File>
     */
    public function images(): array
    {
        return Collection::from($this->relatedQuery('news_images')->sort('pos'))
            ->map(function (NewsImagesEntity $e) {
                return $e->file();
            })
            ->toArray();
    }
}
