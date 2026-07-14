<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use investmap\modules\publications\PublicationService;
use vakata\cache\CacheInterface;
use vakata\views\Views;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\components\Site;
use webpublic\modules\WidgetInterface;

class PublicationSearchTemplate
{
    /**
     * @param PublicationService $service
     * @param Site $site
     * @param Page $page
     * @param CacheInterface $cache
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected PublicationService $service,
        protected Site $site,
        protected Page $page,
        protected CacheInterface $cache,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('publications', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        $q = (string)$req->getQuery('q', '', 'string');
        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            min(50, $this->params->getInt('perpage', 10) ?: 10),
            $req->getQuery(),
            $req->getUrl()->getRealPath(true)
        );
        $searchParams = [
            'keywords'     => $req->getQuery('keywords', '', 'string'),
            'region'       => $req->getQuery('region', 0, 'int'),
            'municipality' => $req->getQuery('municipality', 0, 'int'),
            'city'         => $req->getQuery('city', 0, 'int'),
            'type'         => $req->getQuery('type', 0, 'int'),
            'area_from'    => $req->getQuery('area_from', 0, 'int'),
            'area_to'      => $req->getQuery('area_to', 0, 'int'),
            'completion'   => $req->getQuery('completion', 0, 'int'),
            'ownership'    => $req->getQuery('ownership', 0, 'int'),
            'electricity'  => $req->getQuery('electricity', 0, 'int'),
            'water'        => $req->getQuery('water', 0, 'int'),
            'sewage'       => $req->getQuery('sewage', 0, 'int'),
            'gas'          => $req->getQuery('gas', 0, 'int'),
            'greenfield'   => $req->getQuery('greenfield', 0, 'int'),
            'internet'     => $req->getQuery('internet', 0, 'int'),
            'certificates' => $req->getQuery('certificates', 0, 'int'),
            'renewable'    => $req->getQuery('renewable', 0, 'int'),
            'waste'        => $req->getQuery('waste', 0, 'int'),
        ];
        $lang = (string)$this->page->language()->code();

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            min(50, $this->params->getInt('perpage', 10) ?: 10),
            $req->getQuery(),
            $req->getUrl()->getRealPath(true)
        );
        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            $lang,
            [],
            $pagination->getCurrentPage(),
            $pagination->getPerPage(),
            $searchParams
        );
        $pagination->setItemsCount($count);

        list($typesOptions, $completionsOptions, $ownershipsOptions, $regionsOptions) = $this->searchOptions();

        $municipalitiesOptions = $this->cache->getSet('municipalitiesOptions_' . $lang, function () {
            return $this->service->getMunicipalities($this->page->language()->code());
        });

        $citiesOptions = $this->cache->getSet('citiesOptions_' . $lang, function () {
            return $this->service->getCities($this->page->language()->code());
        });

        return new Response(
            200,
            $this->views->render(
                'publications::search',
                [
                    'page'                  => $this->page,
                    'q'                     => $q,
                    'pagination'            => $pagination,
                    'items'                 => $items,
                    'widgets'               => $this->widgets,
                    'typesOptions'          => $typesOptions,
                    'completionsOptions'    => $completionsOptions,
                    'ownershipsOptions'     => $ownershipsOptions,
                    'regionsOptions'        => $regionsOptions,
                    'municipalitiesOptions' => $municipalitiesOptions,
                    'citiesOptions'         => $citiesOptions,
                    'searchParams'          => $searchParams
                ]
            )
        );
    }

    private function searchOptions(): array
    {
        $lang = $this->page->language()->code();
        $typesOptions = $this->cache->getSet('typesOptions', function () use ($lang) {
            return $this->service->getNomecOptions($lang, 'nomenc_types', 'type');
        });
        $completionsOptions = $this->cache->getSet('completionsOptions', function () use ($lang) {
            return $this->service->getNomecOptions($lang, 'nomenc_completions', 'completion');
        });
        $ownershipsOptions = $this->cache->getSet('ownershipsOptions', function () use ($lang) {
            return $this->service->getNomecOptions($lang, 'nomenc_ownerships', 'ownership');
        });
        $regionsOptions = $this->cache->getSet('regionsOptions', function () use ($lang) {
            return $this->service->getNomecOptions($lang, 'regions', 'region');
        });

        return [
            $typesOptions,
            $completionsOptions,
            $ownershipsOptions,
            $regionsOptions,
        ];
    }
}
