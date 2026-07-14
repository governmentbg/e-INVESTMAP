<?php

declare(strict_types=1);

namespace investmap\modules\requests;

use schema\RequestsEntity;
use vakata\di\DIContainer;
use vakata\intl\Intl;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\RequestsEntity,RequestsService>
*/
class RequestsModule extends CRUDModule
{
    public const string NAME = 'requests';
    public function __construct(
        DIContainer $container,
        string $slug = '',
    ) {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'file',
            'olive',
            '',
            'requests',
            CRUDController::class,
            namespace\RequestsService::class,
        );
    }

    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        $service = $this->getService();
        $table->removeColumn('request');
        $table->removeColumn('note');
        $table->removeColumn('egn');
        $table->removeColumn('documents');
        $table->getColumn('usr')->setMap(function (mixed $v, RequestsEntity $row) {
            return $row->users->name;
        });
        $table->getColumn('approved')->setMap(function (mixed $v) {
            return $v ? 'Да' : 'Не';
        });

        foreach ($table->getRows() as $row) {
            if ($row->getData()->approved) {
                $row->addClass('positive');
                $row->removeOperation('update');
                $row->removeOperation('delete');
                $row->getOperation('read')?->show();
            }
        }

        return $table;
    }
    public function canRead(): bool
    {
        return true;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $service = $this->getService();
        $form->removeField('request');
        $form->removeField('created');
        $form->getField('id_type')->setType('select')
            ->setOption('values', ['БУЛСТАТ' => 'БУЛСТАТ/ЕИК','ЕГН' => 'ЕГН','ЛНЧ' => 'ЛНЧ']);
        if (!$service->isModerator()) {
            $form->removeField('approved');
            $form->getField('note')->setType('textarea')->disable();
            $form->removeField('usr');
            $form->removeField('egn');
        } else {
            $form->getField('approved')->setType('select')->setOption('values', ['НЕ', 'ДА']);
            $form->getField('note')->setType('textarea');
            $form->getField('usr')->disable();
            $form->getField('egn')->disable();
        }
        $form->getField('documents')->setType('files')->setName('documents');
        if ($form->getContext('type') == 'create') {
            $form->removeField('usr');
            $form->removeField('egn');
            $form->removeField('approved');
            $form->removeField('note');
        }

        $form->getValidator()->remove('created');
        $form->getValidator()->remove('usr');
        $form->getValidator()->remove('egn');
        $form->getValidator()->remove('note');
        $form->getValidator()->remove('approved');

        if ($form->getContext('type') == 'create') {
            $form->getValidator()->required('name');
            $form->setLayout([
                ['id_type', 'id'],
                ['name'],
                ['documents']
            ]);
        } else {
            if (!$service->isModerator()) {
                $form->setLayout([
                    ['id_type', 'id'],
                    ['name'],
                    ['documents'],
                    ['note']
                ]);
            } else {
                $form->setLayout([
                    ['id_type', 'id'],
                    ['name'],
                    ['documents'],
                    ['usr', 'egn'],
                    ['note'],
                    ['approved']
                ]);
            }
        }
        return $form;
    }
}
