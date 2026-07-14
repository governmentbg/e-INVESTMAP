<?php

namespace investmap\modules\nsi;

use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\NsiEntity>
 */
class NsiService extends CRUDService
{
    public function __construct(
        NsiModule $module,
        DBInterface $db,
        User $user,
        protected Intl $intl
    ) {
        parent::__construct($module, $db, $user);
    }
    protected function entities(): TableQueryMapped
    {
        return parent::entities()
            ->with('region_regions');
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->limitOnMainTable(true)
            ->columns([ 'region_regions.name_bg', 'k', 'v' ]);
    }
    public function name(Entity $entity): string
    {
        $keys = $this->keys();
        $intl = $this->intl;

        return $intl($keys[$entity->k] ?? $entity->k);
    }
    public function delete(mixed $id): void
    {
        throw new CRUDException();
    }
    public function keys(): array
    {
        return [
            'population_district'           => 'nsi.labor_market.population_district',
            'labor_force'                   => 'nsi.labor_market.labor_force',
            'economic_activity_coefficient' => 'nsi.labor_market.economic_activity_coefficient',
            'employed_persons'              => 'nsi.labor_market.employed_persons',
            'occupancy_rate'                => 'nsi.labor_market.occupancy_rate',
            'unemployed_persons'            => 'nsi.labor_market.unemployed_persons',
            'unemployment_rate'             => 'nsi.labor_market.unemployment_rate',
            'average_annual_salary'         => 'nsi.labor_market.average_annual_salary',
            'availability_of_personnel_bg'     => 'nsi.availability_of_personnel',
            'availability_of_personnel_en'     => 'nsi.availability_of_personnel_en',
            'higher_education'              => 'nsi.educational_institutions.higher_education',
            'enrolled_students'             => 'nsi.educational_institutions.enrolled_students',
            'graduate_students'             => 'nsi.educational_institutions.graduate_students',
        ];
    }

    public function validate(Entity $entity): Entity
    {
        $params = [
            "region" => $entity->region,
            "key" => $entity->k,
        ];
        if (!is_null($entity->nsi)) {
            $params['nsi'] = $entity->nsi;
        }

        if (
            $this->db->one('SELECT count(*) FROM nsi WHERE region = :region and k = :key '
            . (!is_null($entity->nsi) ? ' AND nsi <> :nsi ' : "" ), $params) !== 0
        ) {
                throw new CRUDException("nsi.validation.region_key_not_unique");
        }

        return $entity;
    }
   /**
     * @return array<int,string>
     */
    public function regions(): array
    {
        return $this->db->all(
            "SELECT region, name_bg FROM regions ORDER BY name_bg",
            null,
            'region',
            true
        );
    }
}
