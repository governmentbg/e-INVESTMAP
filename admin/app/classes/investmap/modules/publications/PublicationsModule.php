<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use RuntimeException;
use schema\PublicationsEntity;
use vakata\config\Config;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDModule;
use vakata\di\DIContainer;
use webadmin\api\APIProviderInterface;
use webadmin\components\html\Button;
use webadmin\modules\PermissionsModuleInterface;
use webadmin\modules\site\TemplateInterface;
use webadmin\modules\site\TemplateProviderInterface;
use webadmin\modules\site\WidgetInterface;
use webadmin\modules\site\WidgetProviderInterface;

/**
 * @extends CRUDModule<\schema\PublicationsEntity,PublicationsService>
 */
class PublicationsModule extends CRUDModule implements
    PermissionsModuleInterface,
    TemplateProviderInterface,
    WidgetProviderInterface,
    APIProviderInterface
{
    public const string NAME = 'publications';

    public function __construct(
        DIContainer $container,
        protected Config $config,
        string $slug = ''
    ) {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'map marked alternate',
            'teal',
            '',
            'publications',
            namespace\PublicationsController::class,
            namespace\PublicationsService::class,
            __DIR__ . '/views'
        );
    }
    public function permissions(): array
    {
        return ['publications/moderator', 'publications/tech'];
    }
    public function hasHistory(): bool
    {
        return true;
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
        $service = $this->getService();
        $expirateType1 = $this->config->getString('PUBLICATION_TYPE1_EXPIRATION', "6 month");
        $expirateTypeOthers = $this->config->getString('PUBLICATION_OTHER_TYPE_EXPIRATION', "10 year");
        $types = $service->nomenc('type');
        $statuses = $service->nomenc('statusall');
        $table = parent::listingCallback($table);
        $table->setColumns(['status', 'type', 'name_bg', 'updated']);
        $table
            ->getColumn('type')
            ->setMap(function (mixed $v) use ($types) {
                return $types[$v] ?? '';
            })
            ->setFilter(
                (new Form())
                    ->addField(new Field(
                        "select",
                        [ 'name' => 'type' ],
                        [ 'label' => $this->name . '.filters.type', 'values' => $types ]
                    ))
            );
        $table
            ->getColumn('updated')
            ->setMap(function (mixed $v, PublicationsEntity $row) use ($expirateType1, $expirateTypeOthers) {
                return $v ?
                     date(
                         'd.m.Y H:i',
                         strtotime($row->type == 1
                            ? "+" . $expirateType1
                            : "+" . $expirateTypeOthers, strtotime($v) ?: 0) ?: 0
                     ) :
                     '-';
            });
        $table
            ->getColumn('status')
            ->setMap(function (mixed $v) use ($statuses) {
                return $statuses[$v] ?? '';
            })
            ->setFilter(
                (new Form())
                    ->addField(new Field(
                        "select",
                        [ 'name' => 'status' ],
                        [ 'label' => $this->name . '.filters.status', 'values' => $statuses ]
                    ))
            );
        foreach ($table->getRows() as $v) {
            if ($v->hasOperation('update')) {
                $v->removeOperation('read');
            }
            $v->getOperation('history')?->show();
            if ($v->getData()->published || $v->getData()->status == 3) {
                $v->addOperation(
                    (new Button('renew'))
                        ->setIcon('refresh')
                        ->setClass('mini icon green button')
                        ->setAttr('href', $this->slug . '/renew/' . $v->getAttr('id'))
                );
            }
        }
        return $table;
    }
    public function formCallback(Form $form): Form
    {
        $form = parent::formCallback($form);
        $form->getValidator()->remove('created');
        $form->getValidator()->remove('updated');
        $service = $this->getService();
        $form->removeField('publication');
        $form->removeField('created');
        $form->removeField('updated');
        $form->removeField('polygon');
        $form->removeField('slug_bg');
        $form->removeField('slug_en');
        $form->removeField('description_bg_html');
        $form->removeField('description_en_html');
        $form->removeField('internet');
        $form->removeField('expire_soon_notification');
        if (!$service->isModerator() && !$service->isTech()) {
            $form->removeField('tech');
        } else {
            $form->getField('tech')
                ->setType('select')
                ->setOption('values', ['' => '-- не --'] + $service->nomenc('centers'));
        }
        if ($form->getField('type')->getValue('') != '4') {
            $form->removeField('partner_eik');
            $form->removeField('partner_main');
        } else {
            $form->getField('partner_main')->setType('checkbox');
        }
        $form->getField('account')
            ->setType('select')
            ->setOption('values', $service->nomenc('accounts'));
        $form->getField('cadnum')->setType('json')
            ->setOption('form', (new Form())->addField(new Field('text', ['name' => 'num'], ['label' => 'num'])));
        $form->getField('contacts_bg')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'name']))
                    ->addField(new Field('text', ['name' => 'position'], ['label' => 'position']))
                    ->addField(new Field('text', ['name' => 'phone'], ['label' => 'phone']))
                    ->addField(new Field('text', ['name' => 'mail'], ['label' => 'mail']))
            );
        $form->getField('contacts_en')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name'], ['label' => 'name']))
                    ->addField(new Field('text', ['name' => 'position'], ['label' => 'position']))
                    ->addField(new Field('text', ['name' => 'phone'], ['label' => 'phone']))
                    ->addField(new Field('text', ['name' => 'mail'], ['label' => 'mail']))
            );
        $form->getField('highways')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name_bg'], ['label' => 'name_bg']))
                    ->addField(new Field('text', ['name' => 'name_en'], ['label' => 'name_en']))
                    ->addField(new Field('text', ['name' => 'distance'], ['label' => 'distance']))
            );
        $form->getField('airports')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name_bg'], ['label' => 'name_bg']))
                    ->addField(new Field('text', ['name' => 'name_en'], ['label' => 'name_en']))
                    ->addField(new Field('text', ['name' => 'distance'], ['label' => 'distance']))
            );
        $form->getField('equipment')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name_bg'], ['label' => 'name_bg']))
                    ->addField(new Field('text', ['name' => 'name_en'], ['label' => 'name_en']))
                    ->addField(new Field('text', ['name' => 'description_bg'], ['label' => 'description_bg']))
                    ->addField(new Field('text', ['name' => 'description_en'], ['label' => 'description_en']))
            );
        $form->getField('stations')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name_bg'], ['label' => 'name_bg']))
                    ->addField(new Field('text', ['name' => 'name_en'], ['label' => 'name_en']))
                    ->addField(new Field('text', ['name' => 'distance'], ['label' => 'distance']))
            );
        $form->getField('ports')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name_bg'], ['label' => 'name_bg']))
                    ->addField(new Field('text', ['name' => 'name_en'], ['label' => 'name_en']))
                    ->addField(new Field('text', ['name' => 'distance'], ['label' => 'distance']))
            );
        $form->getField('documents')->setType('json')
            ->setOption(
                'form',
                (new Form())
                    ->addField(new Field('text', ['name' => 'name_bg'], ['label' => 'name_bg']))
                    ->addField(new Field('text', ['name' => 'name_en'], ['label' => 'name_en']))
                    ->addField(new Field('file', ['name' => 'file'], ['label' => 'file']))
            );
        $form->addField(new Field('images', ['name' => 'publication_images'], ['label' => 'images']));
        $form->getField('img')->setType('image');
        $form->getField('ads')->setType('files');
        $form->getField('aos')->setType('files');
        $form->getField('notary')->setType('files');
        $form->getField('orders')->setType('files');
        $form->getField('descisions')->setType('files');
        $form->getField('contracts')->setType('files');
        $form->getField('protocols')->setType('files');
        $form->getField('others')->setType('files');
        $form->getField('representation')->setType('files');
        // TODO: add validation ONLY IF status is for publish / published
        $form->getField('type')
            ->setType('select')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->nomenc('type'))
            ->setAttr('data-redraw', '1');
        $form->getField('status')
            ->setType('select')
            ->setAttr('data-redraw', '1')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->nomenc('status'));
        $form->getField('completion')
            ->setType('select')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->nomenc('completion'));
        $form->getField('ownership')
            ->setType('select')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->nomenc('ownership'));
        $form->getField('ownership_company')
            ->setType('select')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->nomenc('ownership_company'));
        $form->getField('city')
            ->setType('select')
            ->setOption('values', ['' => '-- моля изберете --'] + $service->nomenc('city'));
        $form->getField('address_bg')->setType('textarea');
        $form->getField('address_en')->setType('textarea');
        $form->getField('description_bg')->setType('simplemarkdown')
            ->setOption('label_preview', 'publications.columns.description_bg_preview');
        $form->getField('description_en')->setType('simplemarkdown')
            ->setOption('label_preview', 'publications.columns.description_en_preview');
        $form->getField('investors_bg')->setType('textarea');
        $form->getField('investors_en')->setType('textarea');
        $form->getField('rent_bg')->setType('textarea');
        $form->getField('rent_en')->setType('textarea');
        $form->getField('logistics_bg')->setType('textarea');
        $form->getField('logistics_en')->setType('textarea');
        $form->getField('regulations_bg')->setType('textarea');
        $form->getField('regulations_en')->setType('textarea');
        $form->getField('parameters_bg')->setType('textarea');
        $form->getField('parameters_en')->setType('textarea');
        $form->getField('environment_bg')->setType('textarea');
        $form->getField('environment_en')->setType('textarea');
        $form->getField('certificates_bg')->setType('textarea');
        $form->getField('certificates_en')->setType('textarea');
        $form->getField('renewable_description_bg')->setType('textarea');
        $form->getField('renewable_description_en')->setType('textarea');
        $form->getField('waste_bg')->setType('textarea');
        $form->getField('waste_en')->setType('textarea');
        $form->getField('stores_bg')->setType('textarea');
        $form->getField('stores_en')->setType('textarea');
        $form->getField('services_bg')->setType('textarea');
        $form->getField('services_en')->setType('textarea');
        $form->getField('incentives_bg')->setType('textarea');
        $form->getField('incentives_en')->setType('textarea');
        $form->getField('taxes_bg')->setType('textarea');
        $form->getField('taxes_en')->setType('textarea');
        $form->getField('water')->setType('checkbox');
        $form->getField('gas')->setType('checkbox');
        $form->getField('greenfield')->setType('checkbox');
        $form->getField('greenfield_description_bg')->setType('textarea');
        $form->getField('greenfield_description_en')->setType('textarea');
        $form->getField('sewage')->setType('checkbox');
        $form->getField('renewable')->setType('checkbox');
        $form->getField('latlon')->setType('mapwithfields');

        if ($form->getContext('type') === 'create' && $form->getField('type')->getValue('') === '') {
            $form->getValidator()->required('type');
            $form->setFields([
                $form->getField('type')
            ]);
            return $form;
        }
        $form->getField('note')->setType('textarea');
        if (!$service->isModerator()) {
            $form->getField('note')->disable();
            $entity = $form->getContext('entity', null);
            if ($form->getContext('type') === 'create' || ($entity && !strlen(trim($entity->note)))) {
                $form->removeField('note');
            }
        }
        if ($form->getContext('type') === 'update') {
            $form->getValidator()->remove('type');
            $form->getField('type')->disable();
        }
        if ($form->getField('status')->getValue('') == '2' || $form->getField('status')->getValue('') == '3') {
            if ($form->getField('type')->getValue('') == '4') {
                $form->getValidator()
                    ->required('address_bg')
                    ->required('address_en')
                    ->required('tech')
                    ->required('partner_eik')
                    ->required('img');
            } else {
                $form->getValidator()
                    ->required('address_bg')
                    ->required('address_en')
                    ->required('latlon')
                    ->required('area')
                    ->required('free')
                    ->required('category_bg')
                    ->required('category_en')
                    ->required('activities_bg')
                    ->required('activities_en')
                    ->required('year')
                    ->required('completion')
                    ->required('owner_bg')
                    ->required('owner_en')
                    ->required('ownership')
                    ->required('ownership_company')
                    ->required('img');
            }
        }

        // return $form;
        $form->setLayout([
            'tab:Основни',
            ['type', 'status', 'account'],
            ['tech', 'partner_eik', 'partner_main'],
            ['note'],
            ['name_bg', 'name_en'],
            //['slug_bg', 'slug_en'],
            ['description_bg'],
            ['description_en'],
            ['city'],
            ['address_bg'],
            ['address_en'],
            ['cadnum'],
            ['latlon'],
            ['area', 'free'],
            ['category_bg', 'category_en'],
            ['activities_bg', 'activities_en'],
            ['year', 'completion'],
            'tab:Собственост',
            ['ownership', 'ownership_company'],
            ['owner_bg', 'owner_en'],
            ['site_bg', 'site_en'],
            ['contacts_bg'],
            ['contacts_en'],
            ['investors_bg'],
            ['investors_en'],
            'tab:Стойност',
            ['price_bg'],
            ['price_en'],
            ['rent_bg'],
            ['rent_en'],
            'tab:Инфраструктура',
            ['electricity'],
            ['water'],
            ['water_decription_bg', 'water_decription_en'],
            ['sewage'],
            ['sewage_description_bg', 'sewage_description_en'],
            ['gas'],
            ['greenfield'],
            ['greenfield_description_bg', 'greenfield_description_en'],
            ['highways'],
            ['stations'],
            ['ports'],
            ['airports'],
            ['equipment'],
            ['logistics_bg'],
            ['logistics_en'],
            'tab:Регулации',
            ['regulations_bg'],
            ['regulations_en'],
            ['environment_bg'],
            ['environment_en'],
            ['parameters_bg'],
            ['parameters_en'],
            ['certificates_bg'],
            ['certificates_en'],
            ['renewable'],
            ['renewable_description_bg'],
            ['renewable_description_en'],
            ['waste_bg'],
            ['waste_en'],
            'tab:Местни условия',
            ['services_bg'],
            ['services_en'],
            ['taxes_bg'],
            ['taxes_en'],
            ['incentives_bg'],
            ['incentives_en'],
            'tab:Снимки и материали',
            ['img'],
            ['publication_images'],
            ['documents'],
            'tab:Вътрешни файлове',
            ['ads'],
            ['aos'],
            ['notary'],
            ['orders'],
            ['descisions'],
            ['contracts'],
            ['protocols'],
            ['others'],
            ['representation'],
        ]);
        $entity = $form->getContext('entity', null);
        if ($entity) {
            $form->populate($service->toArray($entity));
        }
        $form->populate($form->getContext('data', []));
        return $form;
    }
    public function getTemplates(): array
    {
        return [ 'publications' ];
    }
    public function getTemplate(string $name): TemplateInterface
    {
        if ($name !== 'publications') {
            throw new RuntimeException();
        }
        return $this->container->instance(PublicationsTemplate::class, [ 'service' => $this->getService() ]);
    }
    public function getWidgets(): array
    {
        return [ 'publications_top' ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        if ($name !== 'publications_top') {
            throw new RuntimeException();
        }
        return $this->container->instance(PublicationsTopWidget::class, [ 'service' => $this->getService() ]);
    }
}
