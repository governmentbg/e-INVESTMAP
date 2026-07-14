<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\BannersEntity>
 */
class BannersService extends CRUDService
{
    public function entities(): TableQueryMapped
    {
        return parent::entities()->sort('pos', false);
    }

    public function bannerOptions(): array
    {
        $items = [];
        //TODO: fix lang
        foreach ($this->db->query('select * from banners')->toArray() as $v) {
            $items[$v['banner']] = $v['title_bg'];
        }
        return $items;
    }
}
