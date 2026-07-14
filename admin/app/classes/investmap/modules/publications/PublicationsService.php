<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use investmap\utility\Helper;
use investmap\utility\Parsedown;
use schema\PublicationsEntity;
use vakata\config\Config;
use vakata\database\DBInterface;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\intl\Intl;
use vakata\mail\driver\SenderInterface;
use vakata\mail\Mail;
use vakata\mail\MailException;
use vakata\user\User;
use webadmin\modules\common\crud\CRUDException;

/**
 * @extends CRUDService<\schema\PublicationsEntity>
 * @implements CRUDServiceVersionedInterface<\schema\PublicationsEntity>
 */
class PublicationsService extends CRUDService implements CRUDServiceVersionedInterface
{
    /** @use CRUDServiceVersionTrait<\schema\PublicationsEntity> */
    use CRUDServiceVersionTrait;

    protected array $accounts = [];

    public function __construct(
        PublicationsModule $module,
        DBInterface $db,
        User $user,
        protected SenderInterface $sender,
        protected Config $config,
        protected Intl $intl
    ) {
        parent::__construct($module, $db, $user);
        $egn = $user->get('egn', '');
        $this->accounts = $this->isModerator() ?
            $this->db->all("SELECT account FROM accounts") :
            $this->db->all("SELECT account FROM account_egns WHERE egn = ?", $egn);

        if ($this->isTech()) {
            $this->accounts[] = 2;
        }
        if (!count($this->accounts)) {
            throw new CRUDException('Нямате достъп до нито един акаунт');
        }
    }
    protected function entities(): TableQueryMapped
    {
        if ($this->isModerator()) {
            return parent::entities();
        }
        if ($this->isTech()) {
            return parent::entities()->where('type = ?', [4]);
        }
        return parent::entities()->filter('account', $this->accounts);
    }
     /** @psalm-suppress all */
    public function listQuery(): TableQueryMapped
    {
        return parent::listQuery()
            ->columns([ 'type', 'name_bg', 'status' ]);
    }
    public function create(array $data = []): Entity
    {
        $data['created'] = date('Y-m-d H:i:s');
        $data['updated'] = null;
        if (!isset($data['note'])) {
            $data['note'] = '';
        }
        if (isset($data['status']) && $data['status'] == 3) {
            $data['updated'] = date('Y-m-d H:i:s');
        }
        $entity = parent::create($data);
        $this->version($entity, 0);
        if ($entity->status == 3 || $entity->status == 4) {
            $this->publish($entity->publication);
        }
        return $entity;
    }
    public function renew(PublicationsEntity $entity): void
    {
        $this->db->query(
            "UPDATE publications SET updated = ?, expire_soon_notification = 0 WHERE publication = ?",
            [ date('Y-m-d H:i:s'), $entity->publication ]
        );
        $this->db->query(
            "UPDATE publications_pub SET updated = ?, expire_soon_notification = 0 WHERE publication = ?",
            [ date('Y-m-d H:i:s'), $entity->publication ]
        );

        $expirateType1 = $this->config->getString('PUBLICATION_TYPE1_EXPIRATION', "6 month");
        $expirateTypeOthers = $this->config->getString('PUBLICATION_OTHER_TYPE_EXPIRATION', "10 year");

        $emails = $this->accountEmails((int) $entity->account);
        $intl = $this->intl;

        $subject = "Срокът на обявата Ви беше удължен успешно";
        $body = "Уважаеми представители на {aname},<br>
Срокът на обявата Ви \"{pname}\" беше успешно подновен. Обявата ще остане активна до {expirate_date}.";
        $emailData = [
            "{aname}" => $entity->accounts->name,
            "{pname}" => $entity->name_bg,
            "{expirate_date}"  => date('d.m.Y H:i', strtotime($entity->type == 1
                ? "+" . $expirateType1
                : "+" . $expirateTypeOthers, (strtotime("now") ?: 0) ?: 0) ?: 0),
        ];

        $message = Helper::emailTemplateReplace(
            array_keys($emailData),
            array_values($emailData),
            $body
        );

        $mail = new Mail($this->config->getString('FROM_EMAIL'), $subject, $message);
        $mail->setTo($emails);
        try {
            $this->sender->send($mail);
        } catch (MailException $e) {
            Helper::storeMail($this->db, $mail);
        }
    }
    public function publish(int $id): void
    {
        $data = $this->db->one("SELECT * FROM publications WHERE publication = ? AND status IN (3,4)", $id);
        if (!$data) {
            throw new CRUDException("No publication");
        }
        $data['updated'] = date('Y-m-d H:i:s');
        try {
            $this->db->begin();
            $this->db->query("DELETE FROM publication_pub_images WHERE publication = ?", $id);
            $this->db->query("DELETE FROM publication_pub_news WHERE publication = ?", $id);
            $this->db->query("DELETE FROM publications_pub WHERE publication = ?", $id);
            $this->db->table('publications_pub')->insert($data);
            $this->db->query(
                "INSERT INTO publication_pub_images SELECT * FROM publication_images WHERE publication = ?",
                $id
            );
            $this->db->query(
                "INSERT INTO publication_pub_news SELECT * FROM publication_news WHERE publication = ?",
                $id
            );
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollback();
        }
    }
    public function read(mixed $id): Entity
    {
        /** @var \schema\PublicationsEntity $entity */
        $entity = parent::read($id);
        $entity->published = (int)$this->db->one(
            "SELECT 1 FROM publications_pub WHERE publication = ?",
            $entity->publication
        ) > 0;
        return $entity;
    }
    public function toArray(Entity $entity, bool $relations = false): array
    {
        $data = parent::toArray($entity, $relations);
        $temp = [];
        foreach ($entity->publication_images as $row) {
            /** @psalm-suppress PossiblyNullPropertyFetch */
            $temp[] = $row->img;
        }
        $data['publication_images'] = $temp;
        return $data;
    }
    protected function fromArray(Entity $entity, array $data = []): void
    {
        if (!isset($data['status'])) {
            $data['status'] = 1;
        }
        if (!in_array($data['status'], array_keys($this->nomenc('status')))) {
            throw new CRUDException('Invalid status');
        }
        if (!in_array($data['account'], $this->accounts)) {
            throw new CRUDException('Invalid status');
        }
        $data['created'] = $entity->created;
        foreach (
            [
            'cadnum','latlon','contacts_bg','contacts_en','highways','airports','stations','documents','polygon',
            'ports','ads','aos','notary','orders','descisions','contracts','protocols','others','representation',
            'equipment'
            ] as $f
        ) {
            if (!isset($data[$f])) {
                $data[$f] = '{}';
            }
            if (is_string($data[$f]) && preg_match('(^(\d+,?)+$)', $data[$f])) {
                $data[$f] = explode(',', $data[$f]);
            }
            if (is_array($data[$f])) {
                $data[$f] = json_encode($data[$f]);
            }
            if (!json_validate((string)$data[$f])) {
                $data[$f] = '{}';
            }
        }
        if (!empty($data['latlon'])) {
            /** @psalm-suppress PossiblyInvalidArgument */
            $latlon = json_decode($data['latlon']);
            if (empty($latlon->lat) && !empty($data['lat']) && empty($latlon->lon) && !empty($data['lon'])) {
                $data['latlon'] = json_encode([
                    "lat" => $data['lat'],
                    "lon" => $data['lon'],
                ]);
            } elseif (empty($latlon->lat) && empty($data['lat']) && empty($latlon->lon) && empty($data['lon'])) {
                $data['latlon'] = '{}';
            }
        }

        foreach (['tech','year','completion','ownership', 'ownership_company','city','img'] as $f) {
            if (!isset($data[$f]) || !(int)$data[$f]) {
                $data[$f] = null;
            }
        }
        if (!isset($data['publication_images'])) {
            $data['publication_images'] = [];
        }
        if (!is_array($data['publication_images'])) {
            $data['publication_images'] = explode(',', $data['publication_images']);
        }
        $temp = [];
        foreach (array_values($data['publication_images']) as $i => $img) {
            if ((int)$img) {
                $temp[] = ['pos' => $i, 'img' => $img ];
            }
        }
        $data['publication_images'] = $temp;

        $pd = new Parsedown();
        $pd->setSafeMode(true);
        $pd->setMarkupEscaped(true);
        $data['description_bg'] = htmlspecialchars(strip_tags($data['description_bg']), ENT_QUOTES, 'UTF-8');
        $data['description_en'] = htmlspecialchars(strip_tags($data['description_en']), ENT_QUOTES, 'UTF-8');
        $data['description_bg_html'] = $pd->text($data['description_bg']);
        $data['description_en_html'] = $pd->text($data['description_en']);

        parent::fromArray($entity, $data);
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        $oldStatus = $entity->status;
        if (!isset($data['note'])) {
            $data['note'] = '';
        }
        $data['type'] = $entity->type;
        if (isset($data['status']) && $data['status'] == 3) {
            $data['updated'] = date('Y-m-d H:i:s');
        }
        $data['expire_soon_notification'] = 0;
        $entity = parent::update($id, $data);
        $this->version($entity, 1);

        if ($oldStatus > 1 && $entity->status == 1) {
            //send email Към акаунта (авторите): отказана обява
            $this->publishCancelNotification($entity, 'cancel');
        }

        if ($oldStatus == 1 && $entity->status == 2) {
            //send email Към модераторите: Нова обява, чакаща одобрение
            $this->waitToApproveNotification($entity);
        }

        if ($entity->status == 3 || $entity->status == 4) {
            $this->publish($entity->publication);

            if ($oldStatus != 4 && $entity->status == 4) {
                $emails = $this->accountEmails((int) $entity->account);

                $subject = "Обявата Ви беше архивирана от администратор";
                $body = "Уважаеми представители на {aname},<br>
Вашата обява \"{pname}\" беше архивирана от администратор на БАИ.<br>
При въпроси или необходимост от допълнителна информация, можете да се свържете с нас.";
                $emailData = [
                    "{aname}" => $entity->accounts->name,
                    "{pname}" => $entity->name_bg,
                ];

                $message = Helper::emailTemplateReplace(
                    array_keys($emailData),
                    array_values($emailData),
                    $body
                );

                $mail = new Mail($this->config->getString('FROM_EMAIL'), $subject, $message);
                $mail->setTo($emails);
                try {
                    $this->sender->send($mail);
                } catch (MailException $e) {
                    Helper::storeMail($this->db, $mail);
                }
            }

            if ($oldStatus != 3) {
                //send email Към акаунта (авторите): публикувана обява
                $this->publishCancelNotification($entity, 'publish');
            }
        }
        return $entity;
    }
    public function delete(mixed $id): void
    {
        throw new CRUDException();
    }
    public function isModerator(): bool
    {
        return $this->user->hasPermission('publications/moderator', true);
    }
    public function isTech(): bool
    {
        return $this->user->hasPermission('publications/tech', true);
    }
    public function name(Entity $entity): string
    {
        return '';
    }
    public function moderatorEmails(): array
    {
        return $this->db->col("SELECT distinct users.mail 
            FROM group_permissions
            JOIN grps ON grps.grp = group_permissions.grp
            JOIN user_groups ON grps.grp = user_groups.grp
            JOIN users ON user_groups.usr = users.usr
            where group_permissions.perm = 'publications/moderator'
            and grps.grp != ?", [ 1 ]);
    }

    public function accountEmails(int $account): array
    {
        return $this->db->col('SELECT DISTINCT users.mail 
                FROM accounts
                JOIN account_egns ON accounts.account = account_egns.account
                JOIN requests ON requests.egn = account_egns.egn
                JOIN users ON requests.usr = users.usr
                WHERE accounts.account = ?', [ $account ]);
    }
    private function publishCancelNotification(PublicationsEntity $entity, string $type): void
    {
        $emails = $this->accountEmails((int)$entity->account);

        if (count($emails)) {
            if ($type == 'cancel') {
                $subject = "Обявата Ви не беше одобрена";
                $body = "Уважаеми представители на {aname},<br>
Вашата обява със заглавие \"{pname}\" не беше одобрена за публикуване от администратор на БАИ.<br>
Моля, проверете дали обявата отговаря на изискванията на платформата и я редактирайте, 
ако желаете да я изпратите отново.";

                $emailData = [
                    '{aname}' => $entity->accounts->name,
                    '{pname}' => $entity->name_bg,
                ];

                $message = Helper::emailTemplateReplace(
                    array_keys($emailData),
                    array_values($emailData),
                    $body
                );

                $mail = new Mail($this->config->getString('FROM_EMAIL'), $subject, $message);
                $mail->setTo($emails);
                try {
                    $this->sender->send($mail);
                } catch (MailException $e) {
                    Helper::storeMail($this->db, $mail);
                }
            } elseif ($type == 'publish') {
                $subject = "Обявата Ви е одобрена и публикувана";
                $body = "Уважаеми представители на {aname},<br>
Обявата Ви със заглавие \"{pname}\" беше одобрена и вече е публикувана на сайта.<br>
Благодарим Ви, че използвате нашата платформа.";
                $emailData = [
                    "{aname}" => $entity->accounts->name,
                    "{pname}" => $entity->name_bg,
                ];

                $message = Helper::emailTemplateReplace(
                    array_keys($emailData),
                    array_values($emailData),
                    $body
                );

                $mail = new Mail($this->config->getString('FROM_EMAIL'), $subject, $message);
                $mail->setTo($emails);
                try {
                    $this->sender->send($mail);
                } catch (MailException $e) {
                    Helper::storeMail($this->db, $mail);
                }
            }
        }
    }

    private function waitToApproveNotification(PublicationsEntity $entity): void
    {
        $emails = $this->moderatorEmails();
        if (count($emails)) {
            $subject = "Нова обява очаква одобрение";
            $body = "Здравейте,<br>
Има нова обява, която очаква одобрение в системата:<br>
Заглавие: {pname}<br>
Публикувана от: {author}<br><br>
Можете да я прегледате и одобрите или отхвърлите от административния панел.";
            $emailData = [
                '{pname}' => $entity->name_bg,
                '{author}' => $this->user->name
            ];

            $message = Helper::emailTemplateReplace(
                array_keys($emailData),
                array_values($emailData),
                $body
            );

            $mail = new Mail($this->config->getString('FROM_EMAIL'), $subject, $message);
            $mail->setTo($emails);

            try {
                $this->sender->send($mail);
            } catch (MailException $e) {
                Helper::storeMail($this->db, $mail);
            }
        }
    }
    /**
     * @return array<int,string>
     */
    public function nomenc(string $type): array
    {
        switch ($type) {
            case 'statusall':
                return $this->db->all(
                    "SELECT status, name_bg FROM nomenc_statuses ORDER BY status",
                    null,
                    'status',
                    true
                );
            case 'status':
                return $this->isModerator() ?
                    $this->db->all(
                        "SELECT status, name_bg FROM nomenc_statuses ORDER BY status",
                        null,
                        'status',
                        true
                    ) :
                    ($this->isTech() ?
                        $this->db->all(
                            "SELECT status, name_bg FROM nomenc_statuses WHERE status IN (1,3,4) ORDER BY status",
                            null,
                            'status',
                            true
                        ) :
                        $this->db->all(
                            "SELECT status, name_bg FROM nomenc_statuses WHERE status IN (1,2,5) ORDER BY status",
                            null,
                            'status',
                            true
                        )
                    );
            case 'type':
                return $this->isModerator() ?
                    $this->db->all(
                        "SELECT type, name_bg FROM nomenc_types ORDER BY type",
                        null,
                        'type',
                        true
                    ) :
                    ($this->isTech() ?
                        $this->db->all(
                            "SELECT type, name_bg FROM nomenc_types WHERE type = 4 ORDER BY type",
                            null,
                            'type',
                            true
                        ) :
                        $this->db->all(
                            "SELECT type, name_bg FROM nomenc_types WHERE type = 1 ORDER BY type",
                            null,
                            'type',
                            true
                        )
                    );
            case 'completion':
                return $this->db->all(
                    "SELECT completion, name_bg FROM nomenc_completions ORDER BY completion",
                    null,
                    'completion',
                    true
                );
            case 'ownership':
                return $this->db->all(
                    "SELECT ownership, name_bg FROM nomenc_ownerships ORDER BY ownership",
                    null,
                    'ownership',
                    true
                );
            case 'ownership_company':
                return $this->db->all(
                    "SELECT ownership, name_bg FROM nomenc_ownerships_company ORDER BY ownership",
                    null,
                    'ownership',
                    true
                );
            case 'city':
                return $this->db->all(
                    "SELECT c.city, (c.name_bg || ' (' || m.name_bg || ', ' || r.name_bg || ')') as name FROM cities c
                    JOIN municipalities m ON m.municipality = c.municipality
                    JOIN regions r ON r.region = m.region
                    ORDER BY c.name_bg",
                    null,
                    'city',
                    true
                );
            case 'centers':
                return $this->db->all(
                    "SELECT tech, name_bg FROM centers ORDER BY tech",
                    null,
                    'tech',
                    true
                );
            case 'accounts':
                return $this->db->all(
                    "SELECT account, name FROM accounts WHERE account IN (??)",
                    [ $this->accounts ],
                    'account',
                    true
                );
            default:
                return [];
        }
    }
}
