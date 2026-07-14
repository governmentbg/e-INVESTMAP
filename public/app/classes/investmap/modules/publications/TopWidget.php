<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use vakata\views\Views;
use webpublic\components\Page;
use webpublic\modules\WidgetInterface;

class TopWidget implements WidgetInterface
{
    /**
     * @param PublicationService $service
     * @param Page $page
     * @param Views $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected PublicationService $service,
        protected Page $page,
        protected Views $views,
        protected array $params = []
    ) {
        $views->addFolder('publications', __DIR__ . '/views');
    }
    public function render(): string
    {
        return $this->views->render(
            'publications::top',
            [
                'page'  => $this->page,
                'title' => $this->params['title'] ?? "",
                'items' => $this->service->top(
                    (string) $this->page->language()->code(),
                    (array)($this->params['types'] ?? []),
                    (int)($this->params['count'] ?? 8)
                )
            ]
        );
    }
}
