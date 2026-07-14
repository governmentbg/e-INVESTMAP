<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use RuntimeException;
use vakata\di\DIContainer;
use webadmin\components\html\Table;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\site\WidgetInterface;
use webadmin\modules\site\WidgetProviderInterface;

/**
* @extends CRUDModule<\schema\BannersEntity,BannersService>
*/
class BannersModule extends CRUDModule implements WidgetProviderInterface
{
    public const string NAME = 'banners';
    public function __construct(DIContainer $container, string $slug = '')
    {
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'image',
            'green',
            '',
            'banners',
            CRUDController::class,
            namespace\BannersService::class
        );
    }

    public function listingCallback(Table $table): Table
    {
        $table = parent::listingCallback($table);
        $table
          ->removeColumn('banner')
          ->removeColumn('img')
          ;

        return $table;
    }

    public function getWidgets(): array
    {
        return [ 'banners', 'banners_single' ];
    }
    public function getWidget(string $name): WidgetInterface
    {
        switch ($name) {
            case 'banners':
                return $this->container->instance(BannersWidget::class, ['service' => $this->getService()]);
            case 'banners_single':
                return $this->container->instance(BannersSingleWidget::class, ['service' => $this->getService()]);
            default:
                throw new RuntimeException();
        }
    }
}
