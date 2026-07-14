<?php

declare(strict_types=1);

namespace investmap\modules\cities;

use schema\CitiesEntity;
use vakata\di\DIContainer;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;

/**
* @extends CRUDModule<\schema\CitiesEntity,CitiesService>
*/
class CitiesModule extends CRUDModule
{
    public const string NAME = 'cities';
    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'city',
            'grey',
            'nomenc',
            'cities',
            CRUDController::class,
            namespace\CitiesService::class,
        );
    }
    public function canRead(): bool
    {
        return false;
    }
    public function canDelete(): bool
    {
        return false;
    }
    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        $table
          ->removeColumn('city');

        $table->getColumn('municipality')
            ->setMap(function (mixed $k, CitiesEntity $row) {
                return $row->municipalities->name_bg;
            });

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();
        $form->removeField('city');
        $form->getField('municipality')
            ->setType('select')
            ->setOption('values', $service->municipalities());

        return $form;
    }
}
