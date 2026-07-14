<?php

declare(strict_types=1);

namespace investmap\modules\ownershipsCompany;

use vakata\di\DIContainer;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\NomencOwnershipsCompanyEntity,CRUDService<\schema\NomencOwnershipsCompanyEntity>>
*/
class OwnershipCompanysModule extends CRUDModule
{
    public const string NAME = 'ownerships_company';
    public function __construct(DIContainer $container, string $slug = '')
    {
        /** @psalm-suppress ArgumentTypeCoercion */
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'compass outline',
            'green',
            'nomenc',
            'nomenc_ownerships_company',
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
