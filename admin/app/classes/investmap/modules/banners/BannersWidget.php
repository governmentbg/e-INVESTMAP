<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use vakata\intl\Intl;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class BannersWidget implements WidgetInterface
{
    public function __construct(
        protected BannersService $service,
        protected Intl $intl
    ) {
    }

    public function getName(): string
    {
        return 'banners';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'title'], ['label' => 'banners.widgets.title', 'translate' => true])
            )
            // ->addField(
            //     new Field(
            //         'select',
            //         ['name' => 'column_cnt'],
            //         ['label' => 'banners.widgets.column_cnt', 'translate' => true, 'values' => ['', 1,2,3,4,6,12]]
            //     )
            // )
            // ->addField(
            //     new Field(
            //         'select',
            //         ['name' => 'loop'],
            //         ['label' => 'banners.widgets.loop', 'translate' => true, 'values' => [0 => 'не', 1 => 'да']]
            //     )
            // )
            ->addField(
                new Field(
                    'multipleselect',
                    ['name' => 'banners[]'],
                    ['label' => 'banners.widgets.banners', 'values' => $this->service->bannerOptions()]
                )
            )
            ->populate($data);
    }
}
