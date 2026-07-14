<?php

declare(strict_types=1);

namespace webadmin\modules\common\crud;

use vakata\di\DIContainer;

/**
 * @template T of \vakata\database\schema\Entity
 * @template S of CRUDServiceInterface<T>
 * @extends CRUDModule<T,S>
 */
class GenericCRUDModule extends CRUDModule
{
    public function __construct(
        protected DIContainer $container,
        protected string $name,
        protected string $slug,
        protected string $table,
        protected string $icon = 'cog',
        protected string $color = 'teal',
        protected string $parent = ''
    ) {
        parent::__construct(
            $container,
            $name,
            $slug,
            $icon,
            $color,
            $parent,
            $table,
            namespace\CRUDController::class,
            /** @phpstan-ignore-next-line */
            namespace\CRUDService::class,
            null
        );
    }
}
