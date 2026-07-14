<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use investmap\modules\news\NewsService;
use vakata\views\Views;
use RuntimeException;
use schema\PublicationsPubEntity;
use vakata\cache\CacheInterface;
use vakata\di\DIContainer;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\http\Uri;
use webpublic\components\Pagination;
use webpublic\components\ParamsContainer;
use webpublic\modules\WidgetInterface;

class PublicationTemplate
{
    public const string PUBLICATIONS_SLUG = '/publications/';
    /**
     * @param PublicationService $service
     * @param Page $page
     * @param Views $views
     * @param ParamsContainer $params
     * @param array<string,list<WidgetInterface>> $widgets
     */
    public function __construct(
        protected PublicationService $service,
        protected NewsService $newsService,
        protected CacheInterface $cache,
        protected DIContainer $container,
        protected Page $page,
        protected Views $views,
        protected ParamsContainer $params,
        protected array $widgets = []
    ) {
        $views->addFolder('publications', __DIR__ . '/views');
    }
    public function get(Request $req): Response
    {
        //maps points request
        if ($req->getQuery('maps', 0, 'int')) {
            return $this->maps($req);
        }

        /** @var Uri $turl */
        $turl = $req->getAttribute('turl');
        if ((int)$turl->getSegment(0)) {
             //news
            if ($req->getQuery('news', 0, 'int')) {
                return $this->news($req, (int)$turl->getSegment(0));
            }

            $publications = $this->service->single((int)$turl->getSegment(0));
            if (!$publications) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'publications::single',
                    [
                        'page' => $this->page,
                        'widgets' => $this->widgets,
                        'publications' => $publications
                    ]
                )
            );
        }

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
            'internet'     => $req->getQuery('internet', 0, 'int'),
            'greenfield'   => $req->getQuery('greenfield', 0, 'int'),
            'certificates' => $req->getQuery('certificates', 0, 'int'),
            'renewable'    => $req->getQuery('renewable', 0, 'int'),
            'waste'        => $req->getQuery('waste', 0, 'int'),
        ];

        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            min(50, $this->params->getInt('perpage', 10) ?: 10),
            $req->getQuery(),
            $req->getUrl()->getRealPath(true)
        );
        [ 'count' => $count, 'items' => $items ] = $this->service->listing(
            (string)$this->page->language()->code(),
            (array) $this->params->getArray('types', []),
            $pagination->getCurrentPage(),
            $pagination->getPerPage(),
            $searchParams
        );

        $pagination->setItemsCount($count);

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

        $municipalitiesOptions = $this->cache->getSet('municipalitiesOptions_' . $lang, function () {
            return $this->service->getMunicipalities($this->page->language()->code());
        });

         $citiesOptions = $this->cache->getSet('citiesOptions_' . $lang, function () {
            return $this->service->getCities($this->page->language()->code());
         });

        return new Response(
            200,
            $this->views->render(
                'publications::listing',
                [
                    'page'               => $this->page,
                    'widgets'            => $this->widgets,
                    'publications'       => $items,
                    'pagination'         => $pagination,
                    'typesOptions'       => $typesOptions,
                    'completionsOptions' => $completionsOptions,
                    'ownershipsOptions'  => $ownershipsOptions,
                    'regionsOptions'     => $regionsOptions,
                    'municipalitiesOptions' => $municipalitiesOptions,
                    'citiesOptions'         => $citiesOptions,
                    'searchParams'          => $searchParams
                ]
            )
        );
    }

    protected function maps(Request $req): Response
    {
        $searchParams = [
            'keywords'     => $req->getQuery('keywords', '', 'string'),
            'region'       => $req->getQuery('region', 0, 'int'),
            'municipality' => $req->getQuery('municipality', 0, 'int'),
            'city'         => $req->getQuery('city', 0, 'int'),
            'type'         => $req->getQuery('type'),
            'area_from'    => $req->getQuery('area_from', 0, 'int'),
            'area_to'      => $req->getQuery('area_to', 0, 'int'),
            'completion'   => $req->getQuery('completion', 0, 'int'),
            'ownership'    => $req->getQuery('ownership', 0, 'int'),
            'electricity'  => $req->getQuery('electricity', 0, 'int'),
            'water'        => $req->getQuery('water', 0, 'int'),
            'sewage'       => $req->getQuery('sewage', 0, 'int'),
            'gas'          => $req->getQuery('gas', 0, 'int'),
            'internet'     => $req->getQuery('internet', 0, 'int'),
            'greenfield'   => $req->getQuery('greenfield', 0, 'int'),
            'certificates' => $req->getQuery('certificates', 0, 'int'),
            'renewable'    => $req->getQuery('renewable', 0, 'int'),
            'waste'        => $req->getQuery('waste', 0, 'int'),
        ];
        $lang = $this->page->language()->code();

        $publications = $this->service->map(
            (string)$lang,
            $searchParams
        );

        $res = [];
        foreach ($publications as $v) {
            /** @psalm-suppress all */
            $res[] = [
                'title'   => $v->{'name_' . $lang },
                'address' => $v->{'address_' . $lang },
                'type'    => $v->type,
                'lat'     => $v->latlon()['lat'] ?? 0,
                'lon'     => $v->latlon()['lon'] ?? 0,
                'image'   => !is_null($v->image()) ? $req->getUrl()->linkTo($v->image()->link(), [], true) : "",
                'link'    => $req->getUrl()->linkTo($lang . self::PUBLICATIONS_SLUG . $v->slugUrl($lang), [], true)
            ];
        }

        return (new Response(200))
                ->setContentTypeByExtension('json')
                ->setBody(json_encode($res) ?: '{}');
    }

    public function news(Request $req, int $publication): Response
    {
        $pagination = new Pagination(
            max(1, $req->getQuery('p', 1, 'int')),
            min(50, $this->params->getInt('perpage', 8) ?: 8),
            $req->getQuery(),
            $req->getUrl()->getRealPath(true)
        );
        [ 'count' => $count, 'items' => $items ] = $this->newsService->listingByPublication(
            (int)$this->page->language()->lang(),
            $publication,
            $pagination->getCurrentPage(),
            $pagination->getPerPage()
        );
        $pagination->setItemsCount($count);

        return new Response(
            200,
            $this->views->render(
                'publications::_news_items',
                [
                    'page'       => $this->page,
                    'news'       => $items,
                    'pagination' => $pagination
                ]
            )
        );
    }
}
