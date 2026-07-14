<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\modules\WidgetInterface;

class BannersSingleWidget implements WidgetInterface
{
    /**
     * @param BannersService $service
     * @param Page $page
     * @param Views $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected BannersService $service,
        protected Page $page,
        protected Views $views,
        protected array $params = []
    ) {
        $views->addFolder('banners', __DIR__ . '/views');
    }
    public function render(): string
    {
        return $this->views->render(
            'banners::single',
            [
                'page'  => $this->page,
                'item' => $this->service->single((int) $this->params['banners'])
            ]
        );
    }
}
