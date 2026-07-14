<?php

declare(strict_types=1);

namespace investmap\modules\nsi;

use DateTime;
use schema\NsiEntity;
use vakata\di\DIContainer;
use vakata\intl\Intl;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\HTML;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;

/**
* @extends CRUDModule<\schema\NsiEntity,NsiService>
*/
class NsiModule extends CRUDModule
{
    public const string NAME = 'nsi';
    public function __construct(
        DIContainer $container,
        protected Intl $intl,
        string $slug = ''
    ) {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'chartline',
            'green',
            '',
            'nsi',
            CRUDController::class,
            namespace\NsiService::class,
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
        $service = $this->getService();
        $keys = $service->keys();
        $intl = $this->intl;

        $table->getColumn('region')
            ->setMap(function (mixed $k, NsiEntity $row) {
                return $row->region_regions->name_bg;
            });

        $table->getColumn('k')
            ->setMap(function (mixed $k, NsiEntity $row) use ($keys, $intl) {
                return $intl($keys[$row->k] ?? $row->k);
            })
            ->setFilter(
                (new Form())
                ->addField(new Field(
                    "select",
                    [ 'name' => 'k' ],
                    [ 'label' => $this->name . '.filters.k', 'values' => $keys, 'translate' => true ]
                ))
            );

        $table->getColumn('updated')
            ->setMap(function (mixed $v) {
                 return !is_null($v) ? new HTML(
                     date('d.m.Y', strtotime($v) ?: null)
                 ) : "";
            });

        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();
        $form->removeField('nsi');

        $form->getField('region')
            ->setType('select')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->regions());

        $form->getField('k')
            ->setType('select')
            ->setOption('translate', true)
            ->setOption('values', ['' => '-- моля изберете --'] + $service->keys());

        $form->getField('v')->setType('textarea');

        if ($form->hasValidator()) {
            $validator = $form->getValidator();
            $validator->required('v');
            $validator->required('k');
            $validator->required('updated');
            $form->setValidator($validator);
        }
        return $form;
    }
}
