<?php

declare(strict_types=1);

namespace webadmin\modules\site\news;

use vakata\database\DBInterface;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;

/**
 * @extends CRUDService<\schema\NewsEntity>
 * @implements CRUDServiceVersionedInterface<\schema\NewsEntity>
 */
class NewsService extends CRUDService implements CRUDServiceVersionedInterface
{
    /** @use CRUDServiceVersionTrait<\schema\NewsEntity> */
    use CRUDServiceVersionTrait;

    public function __construct(NewsModule $module, DBInterface $db, User $user)
    {
        if (!$user->site) {
            throw new CRUDException('No site configured for user');
        }
        if (!count($user->languages ?? [])) {
            throw new CRUDException('No languages configured for user');
        }
        parent::__construct($module, $db, $user);
    }
    protected function entities(): TableQueryMapped
    {
        $entities = parent::entities()
            ->filter('site', $this->user->site)
            ->filter('lang', array_keys($this->user->languages))
            ->with('tags');
        if (!$this->user->hasPermission('publications/moderator') && $this->user->hasPermission('publications/tech')) {
            $entities->filter('publications.type', 4);
        }
        return $entities;
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->limitOnMainTable(true)
            ->columns([ 'lang', 'fordate', 'title', 'hidden', 'tags.tag', 'tags.name' ]);
    }
    public function create(array $data = []): Entity
    {
        $data['site'] = $this->user->site;
        if (!isset($data['image']) || !(int)$data['image']) {
            $data['image'] = null;
        }
        $entity = parent::create($data);
        $images = array_filter(explode(',', $data['images'] ?? ''));
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('news_images')
                ->insert([ 'news' => $entity->news, 'img' => $image, 'pos' => ++$pos ]);
        }
        if (isset($data['publication'])) {
            $this->db->table('publication_news')
                ->insert(['news' => $entity->news, 'publication' => $data['publication']]);
            $this->db->table('publication_pub_news')
                ->insert(['news' => $entity->news, 'publication' => $data['publication']]);
        }
        $this->version($entity, 0, true);
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        unset($data['site']);
        if (!isset($data['image']) || !(int)$data['image']) {
            $data['image'] = null;
        }
        $entity = parent::update($id, $data);
        $images = array_filter(explode(',', $data['images'] ?? ''));
        $this->db->table('news_images')->filter("news", $entity->news)->delete();
        $this->db->table('publication_news')->filter("news", $entity->news)->delete();
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('news_images')
                ->insert([ 'news' => $entity->news, 'img' => $image, 'pos' => ++$pos ]);
        }
        if (isset($data['publication'])) {
            $this->db->table('publication_news')
                ->insert(['news' => $entity->news, 'publication' => $data['publication']]);
        }
        $this->version($entity, 1, true);
        return $entity;
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    public function tags(): array
    {
        return $this->db->rows("SELECT tag, name FROM tags")->toArray('tag', 'name');
    }
    public function publications(): array
    {
        if (!$this->user->hasPermission('publications/moderator') && $this->user->hasPermission('publications/tech')) {
            return $this->db->rows("SELECT publication, name_bg FROM publications WHERE type = 4")
                ->toArray('publication', 'name_bg');
        }
        return $this->db->rows("SELECT publication, name_bg FROM publications")->toArray('publication', 'name_bg');
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $arr = parent::toArray($entity, $relations);
        $arr['images'] = $entity->images();
        $arr['publication'] = $this->db->val('select publication from publication_news where news = ?', [
            $entity->news
        ]);
        return $arr;
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (isset($data['images'])) {
            if (!is_array($data['images'])) {
                $data['images'] = [];
            }
            $pos = 0;
            $data['news_images'] = [];
            foreach ($data['images'] as $image) {
                $data['news_images'][] = [ 'id' => $image, 'pos' => ++$pos ];
            }
        }
        parent::fromArray($entity, $data);
    }
}
