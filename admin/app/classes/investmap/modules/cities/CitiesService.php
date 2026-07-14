<?php

namespace investmap\modules\cities;

use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\CitiesEntity>
 */
class CitiesService extends CRUDService
{
    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->with('municipalities');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->limitOnMainTable(true)
            ->columns([ 'municipalities.name_bg', 'name_bg' ]);
    }
    public function delete(mixed $id): void
    {
        throw new CRUDException();
    }
    public function municipalities(): array
    {
         return $this->db->all(
             "SELECT municipality, name_bg FROM municipalities ORDER BY name_bg asc",
             null,
             'municipality',
             true
         );
    }
}
