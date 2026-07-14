<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use vakata\intl\Intl;
use webadmin\components\html\Field;
use webadmin\components\html\Form;
use webadmin\modules\site\WidgetInterface;

class BannersSingleWidget implements WidgetInterface
{
    public function __construct(
        protected BannersService $service,
        protected Intl $intl
    ) {
    }

    public function getName(): string
    {
        return 'banners_single';
    }
    public function getForm(array $data = [], array $context = []): Form
    {
        return (new Form())
            ->addField(
                new Field(
                    'select',
                    ['name' => 'banners'],
                    ['label' => 'banners.widgets.banners', 'values' => $this->service->bannerOptions()]
                )
            )
            ->populate($data);
    }
}
