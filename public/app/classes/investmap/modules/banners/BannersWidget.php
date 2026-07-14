<?php

declare(strict_types=1);

namespace investmap\modules\banners;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\modules\WidgetInterface;

class BannersWidget implements WidgetInterface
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
            'banners::show',
            [
                'page'  => $this->page,
                'title' => (string) $this->params['title'],
                // 'column_cnt' => (int) $this->params['column_cnt'],
                // 'loop' => (int) $this->params['loop'],
                'items' => $this->service->get((array) $this->params['banners'])
            ]
        );
    }
}
