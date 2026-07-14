<?php

namespace investmap\modules\requests;

use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\RequestsEntity>
 */
class RequestsService extends CRUDService
{
    protected function entities(): TableQueryMapped
    {
        if ($this->isModerator()) {
            return parent::entities();
        }
        return parent::entities()->filter('usr', $this->user->getID());
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->with('users');
    }
    public function isModerator(): bool
    {
        return $this->user->hasPermission('publications/moderator', true);
    }
    public function create(array $data = []): Entity
    {
        $data['created'] = date('Y-m-d H:i:s');
        $data['approved'] = 0;
        $data['note'] = '';
        $data['usr'] = $this->user->getID();
        $data['documents'] = json_encode(explode(',', $data['documents']));
        $data['egn'] = $this->user->get('egn', '');
        return parent::create($data);
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        if ($entity->approved) {
            throw new CRUDException('Approved');
        }
        $data['usr'] = $entity->usr;
        $data['egn'] = $entity->egn;
        $data['created'] = $entity->created;
        if (!$this->isModerator()) {
            $data['approved'] = 0;
        }
        $data['documents'] = json_encode(explode(',', $data['documents']));
        $entity = parent::update($id, $data);
        if ($entity->approved) {
            $acc = $this->db->one(
                "SELECT account FROM accounts WHERE id = ? AND id_type = ?",
                [ $entity->id, $entity->id_type]
            );
            if (!$acc) {
                $acc = $this->db->query(
                    "INSERT INTO accounts (created, name, id, id_type) VALUES (?,?,?,?)",
                    [ date('Y-m-d H:i:s'), $entity->name, $entity->id, $entity->id_type ]
                )->insertID();
            }
            $this->db->query("INSERT INTO account_egns (account, egn) VALUES (?, ?)", [$acc, $entity->egn]);
        }
        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);
        if ($entity->approved) {
            throw new CRUDException('Approved');
        }
        parent::delete($id);
    }
}
