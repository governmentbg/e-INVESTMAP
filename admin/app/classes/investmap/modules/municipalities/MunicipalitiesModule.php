<?php

declare(strict_types=1);

namespace investmap\modules\municipalities;

use schema\MunicipalitiesEntity;
use vakata\di\DIContainer;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;

/**
* @extends CRUDModule<\schema\MunicipalitiesEntity,MunicipalitiesService>
*/
class MunicipalitiesModule extends CRUDModule
{
    public const string NAME = 'municipalities';
    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'building outline',
            'blue',
            'nomenc',
            'municipalities',
            CRUDController::class,
            namespace\MunicipalitiesService::class,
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
          ->removeColumn('municipality');

        $table->getColumn('region')
            ->setMap(function (mixed $k, MunicipalitiesEntity $row) {
                return $row->region_regions->name_bg;
            });

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();
        $form->removeField('municipality');
        $form->getField('region')
            ->setType('select')
            ->setOption('values', $service->regions());

        return $form;
    }
}
