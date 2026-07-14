<?php

declare(strict_types=1);

namespace investmap\modules\completions;

use vakata\di\DIContainer;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDModule;
use webadmin\modules\common\crud\CRUDService;

/**
* @extends CRUDModule<\schema\NomencCompletionsEntity,CRUDService<\schema\NomencCompletionsEntity>>
*/
class CompletionsModule extends CRUDModule
{
    public const string NAME = 'completions';
    public function __construct(DIContainer $container, string $slug = '')
    {
        /** @psalm-suppress ArgumentTypeCoercion */
        parent::__construct(
            $container,
            self::NAME,
            $slug,
            'hourglass start',
            'blue',
            'nomenc',
            'nomenc_completions',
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
