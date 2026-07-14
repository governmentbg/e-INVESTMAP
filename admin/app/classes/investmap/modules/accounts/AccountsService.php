<?php

namespace investmap\modules\accounts;

use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;

/**
 * @extends CRUDService<\schema\AccountsEntity>
 */
class AccountsService extends CRUDService
{
    public function create(array $data = []): Entity
    {
        throw new CRUDException('Not allowed');
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        $data['id'] = $entity->id;
        $data['id_type'] = $entity->id_type;
        $data['created'] = $entity->created;
        $entity = parent::update($id, $data);
        $this->db->query("DELETE FROM account_egns WHERE account = ?", $entity->account);
        $egns = json_decode($data['egns'] ?? '[]', true) ?? [];
        foreach ($egns as $row) {
            $row['egn'] = trim($row['egn']);
            if (strlen($row['egn'])) {
                $this->db->query("INSERT INTO account_egns (account, egn) VALUES (?,?)", [
                    $entity->account, $row['egn']
                ]);
            }
        }
        return $entity;
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);
        $egns = [];
        foreach ($entity->account_egns as $row) {
            /** @psalm-suppress PossiblyNullPropertyFetch */
            $egns[] = ['egn' => $row->egn];
        }
        $data['egns'] = json_encode($egns);
        return $data;
    }
    protected function entities(): TableQueryMapped
    {
        if ($this->user->hasPermission('publications/moderator')) {
            return parent::entities();
        }
        $egn = $this->user->get('egn', '');
        $accounts = $this->db->all("SELECT account FROM account_egns WHERE egn = ?", $egn);
        if ($this->user->hasPermission('publications/tech')) {
            $accounts[] = 2;
        }
        if (!count($accounts)) {
            throw new CRUDException('Нямате достъп до нито един акаунт');
        }
        return parent::entities()->where('account IN (??)', [$accounts]);
    }
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery();
    }
    public function delete(mixed $id): void
    {
        throw new CRUDException();
    }
}
