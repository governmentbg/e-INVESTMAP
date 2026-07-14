<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use schema\BannersEntity;
use vakata\collection\Collection;
use vakata\config\Config;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use webpublic\components\Site;

class BannersService
{
    public function __construct(
        protected DBInterface $db,
        protected Config $config,
        protected Site $site
    ) {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<BannersEntity>
     */
    protected function repository(): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('banners');
    }
    /**
     * @return Collection<int,BannersEntity>
     */
    public function get(array $ids): Collection
    {
        $repo = $this
            ->repository()
            ->where('banner in (??)', [$ids])
            ->sort('pos', false);

        return $repo->collection(['title_bg', 'title_en', 'link', 'img']);
    }
    /**
     * @return BannersEntity
     */
    public function single(int $id): ?BannersEntity
    {
        return $this
            ->repository()
            ->filter('banner', [$id])
            ->sort('pos', false)
            ->select()[0] ?? null;
    }
}
