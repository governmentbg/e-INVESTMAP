#!/usr/bin/env php
<?php

declare(strict_types=1);

use investmap\utility\Helper;
use vakata\mail\Mail;
use vakata\mail\MailException;
use webadmin\App;

require_once __DIR__ . '/../vendor/autoload.php';

/** @var App $app */
$app = App::init();
$db = $app->db();
$sender = $app->mail();
$config = $app->config();

$expirateType1 = $config->getString('PUBLICATION_TYPE1_EXPIRATION', "6 month");
$expirateTypeOthers = $config->getString('PUBLICATION_OTHER_TYPE_EXPIRATION', "10 year");
$expirationSoon = (int) $config->getInt('PUBLICATION_EXPIRATION_SOON', 5);

//x days before expire
$pubs = $db->all(
    "SELECT p.publication, p.name_bg, p.type, p.account, p.updated, a.name as aname
    FROM publications_pub p 
    JOIN accounts a ON p.account = a.account
    WHERE p.status = 3 and p.expire_soon_notification = 0
   AND (CASE WHEN type = 1 THEN p.updated + interval '" . $expirateType1 . "' 
            ELSE p.updated + interval '" . $expirateTypeOthers . "' 
        END) < ?",
    [ date('Y-m-d H:s:i', strtotime("-" . $expirationSoon . " days")) ]
);

foreach ($pubs as $v) {
    $db->query(
        "UPDATE publications SET expire_soon_notification = 1 WHERE publication = ?",
        [ $v['publication'] ]
    );
    $db->query(
        "UPDATE publications_pub SET expire_soon_notification = 1 WHERE publication = ?",
        [ $v['publication'] ]
    );

    $emails = $db->col('SELECT DISTINCT users.mail 
        FROM accounts
        JOIN account_egns ON accounts.account = account_egns.account
        JOIN requests ON requests.egn = account_egns.egn
        JOIN users ON requests.usr = users.usr
        WHERE accounts.account = ?', [ $v['account'] ]);

    if (count($emails)) {
        $expireteDate = strtotime($v['updated'] . "+" .
            ($v['type'] == 1 ? $expirateType1 : $expirateTypeOthers)) ?: 0;

        $subject = "Обявата Ви изтича скоро";
        $body = "Уважаеми представители на {aname}, <br>
Обявата Ви със заглавие \"{pname}\" ще бъде автоматично архивирана след [{expire_days} дни], 
тъй като срокът ѝ на валидност наближава края си. <br>
Ако желаете, можете да удължите срока на обявата директно от профила си.";
        $emailData = [
            '{aname}' => $v['name_bg'],
            '{pname}' => $v['name_bg'],
            '{expire_days}' => $expirationSoon
        ];

        $message = Helper::emailTemplateReplace(
            array_keys($emailData),
            array_values($emailData),
            $body
        );

        $mail = new Mail($config->getString('FROM_EMAIL'), $subject, $message);
        $mail->setTo($emails);
        try {
            $sender->send($mail);
        } catch (MailException $e) {
            Helper::storeMail($db, $mail);
        }
    }
}
