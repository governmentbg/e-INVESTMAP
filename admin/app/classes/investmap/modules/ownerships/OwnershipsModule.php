<?php

declare(strict_types=1);

namespace investmap\modules\ownerships;

use vakata\di\DIContainer;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\NomencOwnershipsEntity,CRUDService<\schema\NomencOwnershipsEntity>>
*/
class OwnershipsModule extends CRUDModule
{
    public const string NAME = 'ownerships';
    public function __construct(DIContainer $container, string $slug = '')
    {
        /** @psalm-suppress ArgumentTypeCoercion */
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'compass',
            'red',
            'nomenc',
            'nomenc_ownerships',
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
