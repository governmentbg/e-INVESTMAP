<?php

namespace investmap\modules\municipalities;

use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\MunicipalitiesEntity>
 */
class MunicipalitiesService extends CRUDService
{
    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->with('region_regions');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->limitOnMainTable(true)
            ->columns([ 'region_regions.name_bg', 'name_bg' ]);
    }
    public function delete(mixed $id): void
    {
        throw new CRUDException();
    }
    public function regions(): array
    {
         return $this->db->all(
             "SELECT region, name_bg FROM regions ORDER BY name_bg asc",
             null,
             'region',
             true
         );
    }
}
