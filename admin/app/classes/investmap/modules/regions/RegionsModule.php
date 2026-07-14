<?php

declare(strict_types=1);

namespace investmap\modules\regions;

use vakata\di\DIContainer;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\RegionsEntity,CRUDService<\schema\RegionsEntity>>
*/
class RegionsModule extends CRUDModule
{
    public const string NAME = 'regions';
    public function __construct(DIContainer $container, string $slug = '')
    {
        /** @psalm-suppress ArgumentTypeCoercion */
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'building',
            'purple',
            'nomenc',
            'regions',
            CRUDController::class,
            CRUDService::class,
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
}
