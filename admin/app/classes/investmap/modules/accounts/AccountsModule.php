<?php

declare(strict_types=1);

namespace investmap\modules\accounts;

use vakata\di\DIContainer;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\AccountsEntity,AccountsService>
*/
class AccountsModule extends CRUDModule
{
    public const string NAME = 'accounts';
    public function __construct(
        DIContainer $container,
        string $slug = '',
    ) {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'users',
            'teal',
            '',
            'accounts',
            CRUDController::class,
            namespace\AccountsService::class,
        );
    }

    public function canCreate(): bool
    {
        return false;
    }
    public function canRead(): bool
    {
        return false;
    }
    public function canDelete(): bool
    {
        return false;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);

        $form->removeField('account');
        $form->removeField('created');

        $form->getField('id_type')->disable();
        $form->getField('id')->disable();
        $form->getField('name')->disable();
        $form->addField(
            (new Field('json', ['name' => 'egns'], ['label' => 'Лица с достъп']))
                ->setOption('form', (new Form())
                    ->addField(new Field('text', ['name' => 'egn'], ['label' => 'ЕГН / ЛНЧ'])))
        );
        $form->getValidator()->remove('created');
        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($this->getService()->toArray($entity));
        }

        return $form;
    }
}
