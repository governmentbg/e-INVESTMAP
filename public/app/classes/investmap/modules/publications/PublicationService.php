<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use investmap\utility\Helper;
use schema\NsiEntity;
use schema\PublicationsPubEntity;
use vakata\collection\Collection;
use vakata\config\Config;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use vakata\files\FileStorageInterface;
use webpublic\components\Site;

class PublicationService
{
    public function __construct(
        protected DBInterface $db,
        protected FileStorageInterface $files,
        protected Config $config,
        protected Site $site
    ) {
    }

    /**
     * @psalm-suppress all
     * @return TableQueryMapped<PublicationsPubEntity>
     */
    protected function repository(): TableQueryMapped
    {
        /** @psalm-suppress all */
        return $this->db->tableMapped('publications_pub')
            ->with('nomenc_types')
            ->with('cities');
    }

    public function single(int $id): ?PublicationsPubEntity
    {
        $res = $this->repository()
            ->with('news')
            ->with('nomenc_ownerships')
            ->with('nomenc_ownerships_company')
            ->with('cities.municipalities.region_regions')
            ->filter('publication', $id)
            ->filter('publications_pub.status', [
                (int)$this->config->get('NOMENC_STATUS_PUSBLISHED', 0),
                (int)$this->config->get('NOMENC_STATUS_ARCHIVED', 0)
            ])
            ->select()[0] ?? null;

        $attachments = [];
        if ($res && !empty($res->documents)) {
            $attachments = Collection::from(
                /** @psalm-suppress all */
                json_decode($res->documents ?? "", true)
            )
               ->mapKey(function (array $v): int {
                   return (int)$v['file'];
               })
                ->map(function (array $v): array {
                    try {
                        $v['file'] = $this->files->get((string)$v['file']);
                        $pi = pathinfo($v['file']->link());
                        $v['ext'] = $pi['extension'] ?? "";
                        $v['size'] = Helper::formatSizeUnits($v['file']->size());
                    } catch (\Exception $e) {
                        $v['file'] = null;
                        $v['ext']  = null;
                        $v['size'] = null;
                    }

                    return $v;
                })
               ->toArray();
            // @phpstan-ignore property.notFound
            $res->attachments = $attachments;
        }
        if ($res) {
            $nsi = $res->cities?->municipalities?->region_regions->nsi_region ?? [];
            $thousandskeys = [
                'unemployed_persons',
                'average_annual_salary',
                'population_district',
                'enrolled_students',
                'graduate_students',
            ];

            $res->nsidata = $nsi instanceof Collection ? $nsi->map(
                function (NsiEntity $entity) use ($thousandskeys) {
                    if (in_array($entity->k, $thousandskeys)) {
                        $entity->v = number_format(floatval($entity->v), 2, ".", ' ');
                    }
                    return $entity;
                }
            )->toArray() : $nsi;

            $res->nsidataKeys = $nsi instanceof Collection ? $nsi->clone()
                ->mapKey(function (NsiEntity $row): string {
                    return $row->k ?? "";
                })->keys()->toArray() : [];
        }

        return $res;
    }
    /**
     * @return array{count:int,items:Collection<int,PublicationsPubEntity>}
     */
    public function listing(string $lang, array $types, int $page = 1, int $perpage = 10, array $params = []): array
    {
        $repo = $this->repository()
            ->with('cities.municipalities')
            ->with('cities.municipalities.region_regions')
            ->order('municipalities.region, name_' . $lang)
            ->filter('publications_pub.status', (int)$this->config->get('NOMENC_STATUS_PUSBLISHED', 0))
            ->paginate(max(1, $page), $perpage);

        if (count($types)) {
            $repo->filter('publications_pub.type', $types);
        }

        $repo = $this->searchRepo($repo, $params, $lang);

        return [
            'count' => $repo->count(),
            'items' => $repo->collection([ 'name_' . $lang, 'area', 'img', 'region_regions.name_' . $lang ])
        ];
    }

    /**
     * @return Collection<int,PublicationsPubEntity>
     */
    public function top(string $lang, array $types, int $limit = 3): Collection
    {
        $repo = $this->repository()
            ->filter('publications_pub.status', (int)$this->config->get('NOMENC_STATUS_PUSBLISHED', 0))
            ->with('cities.municipalities.region_regions')
            ->limit($limit)
            ->sort('updated', true);
        if ($types) {
            $repo->filter('publications_pub.type', $types);
        }

        return $repo->collection([
            'name_' . $lang,
            'type',
            'address_' . $lang,
            'area',
            'img',
            'region_regions.name_' . $lang
        ]);
    }

     /**
     * @return Collection<int,PublicationsPubEntity>
     */
    public function map(string $lang, array $params = []): Collection
    {
         $repo = $this->repository()
            ->filter('publications_pub.status', (int)$this->config->get('NOMENC_STATUS_PUSBLISHED', 0))
            ->sort('updated', true);

        $repo = $this->searchRepo($repo, $params, $lang);

        return $repo->collection([ 'name_' . $lang, 'address_' . $lang, 'img', 'latlon' ]);
    }

    public function getNomecOptions(string $lang, string $table, string $pk): array
    {
        $items = [];
        $sql = '';
        $orderName = $lang == 'bg' ? "name_bg" : "name_en";
        switch ($table) {
            case "nomenc_types":
                $sql = 'select * from nomenc_types order by pos ASC';
                break;
            case "nomenc_completions":
                $sql = 'select * from nomenc_completions order by ' . $orderName . ' ASC';
                break;
            case "nomenc_ownerships":
                $sql = 'select * from nomenc_ownerships order by ' . $orderName . ' ASC';
                break;
            case "regions":
                $sql = 'select * from regions order by ' . $orderName . ' ASC';
                break;
        }
        if (!empty($sql)) {
            foreach ($this->db->query($sql)->toArray() as $v) {
                unset($v['tsindex']);
                $items[$v[$pk]] = $v;
            }
        }
        return $items;
    }

    public function getCities(string $lang): array
    {
        return $this->db->all(
            'SELECT city c, name_' . $lang . ' n, municipality m FROM cities order by name_' . $lang . ' ASC'
        );
    }
    public function getMunicipalities(string $lang): array
    {
        return $this->db->all(
            'SELECT municipality m, name_' . $lang . ' n, region r FROM municipalities order by name_' . $lang . ' ASC'
        );
    }

    /**
     * @psalm-suppress all
     * @param \vakata\database\schema\TableQueryMapped<PublicationsPubEntity> $repo
     * @param array $params
     * @param string $lang
     * @return TableQueryMapped<PublicationsPubEntity>
     */
    private function searchRepo(TableQueryMapped $repo, array $params, string $lang): TableQueryMapped
    {
        //filter by params
        if (!empty($params['keywords'])) {
             $repo->where(
                 "(
                    publications_pub.tsindex @@ websearch_to_tsquery('simple', ?)
                    or EXISTS (
                        SELECT 1
                        FROM jsonb_array_elements(equipment) AS e(ev)
                        WHERE to_tsvector('simple',
                            coalesce(e.ev->>'name_bg', '') || ' ' ||
                            coalesce(e.ev->>'name_en', '') || ' ' ||
                            coalesce(e.ev->>'description_bg', '') || ' ' ||
                            coalesce(e.ev->>'description_en', '')
                        ) @@ plainto_tsquery('simple', ?)
                    )
                )",
                 [
                    mb_strtolower($params['keywords']),
                    mb_strtolower($params['keywords']),
                 ]
             );
        }

        if ((int) $params['city']) {
            $repo->filter('city', (int) $params['city']);
        } elseif ((int) $params['municipality']) {
            $repo->filter('cities.municipality', (int) $params['municipality']);
        } elseif ((int) $params['region']) {
            $repo->filter('cities.municipalities.region', (int) $params['region']);
        }

        if (is_array($params['type']) || (int) $params['type']) {
            $repo->filter('type', $params['type']);
        }

        $filtersInt = [
            'completion',
            'ownership',
            'electricity',
            'water',
            'sewage',
            'gas',
            'internet',
            'greenfield',
            'renewable',
        ];

        foreach ($filtersInt as $filter) {
            if ((int) $params[$filter]) {
                $repo->filter($filter, (int)$params[$filter]);
            }
        }

        if ((int) $params['area_from']) {
            $repo->filter('area', ['gte' => (int)$params['area_from']]);
        }
        if ((int) $params['area_to']) {
            $repo->filter('area', ['lte' => (int)$params['area_to']]);
        }

        if ((int) $params['waste']) {
            $repo->where('length(waste_' . $lang . ') > 0');
        }
        if ((int) $params['certificates']) {
            $repo->where('length(certificates_' . $lang . ') > 0');
        }

        return $repo;
    }
}
