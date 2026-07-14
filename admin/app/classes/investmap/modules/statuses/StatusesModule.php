<?php

declare(strict_types=1);

namespace investmap\modules\statuses;

use vakata\di\DIContainer;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\NomencStatusesEntity,CRUDService<\schema\NomencStatusesEntity>>
*/
class StatusesModule extends CRUDModule
{
    public const string NAME = 'statuses';
    public function __construct(DIContainer $container, string $slug = '')
    {
        /** @psalm-suppress ArgumentTypeCoercion */
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'project diagram',
            'green',
            'nomenc',
            'nomenc_statuses',
            CRUDController::class,
            CRUDService::class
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
