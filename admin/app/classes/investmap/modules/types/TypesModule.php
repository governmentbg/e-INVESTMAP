<?php

declare(strict_types=1);

namespace investmap\modules\types;

use vakata\di\DIContainer;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\NomencTypesEntity,CRUDService<\schema\NomencTypesEntity>>
*/
class TypesModule extends CRUDModule
{
    public const string NAME = 'types';
    public function __construct(DIContainer $container, string $slug = '')
    {
        /** @psalm-suppress ArgumentTypeCoercion */
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'folder open',
            'yellow',
            'nomenc',
            'nomenc_types',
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
