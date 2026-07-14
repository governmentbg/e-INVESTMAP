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

$pubs = $db->all(
    "SELECT p.publication, p.name_bg, p.type, p.account, a.name as aname
    FROM publications_pub p
    JOIN accounts a ON p.account = a.account
    WHERE p.status = 3
    AND (CASE WHEN p.type = 1 THEN p.updated + interval '" . $expirateType1 . "' 
            ELSE p.updated + interval '" . $expirateTypeOthers . "' 
        END) < ?",
    [ date('Y-m-d H:s:i') ]
);

foreach ($pubs as $v) {
    $db->query(
        "UPDATE publications SET status = 4 WHERE publication = ?",
        [ $v['publication'] ]
    );
    $db->query(
        "UPDATE publications_pub SET status = 4 WHERE publication = ?",
        [ $v['publication'] ]
    );

    $emails = $db->col('SELECT DISTINCT users.mail 
        FROM accounts
        JOIN account_egns ON accounts.account = account_egns.account
        JOIN requests ON requests.egn = account_egns.egn
        JOIN users ON requests.usr = users.usr
        WHERE accounts.account = ?', [ $v['account'] ]);

    if (count($emails)) {
        $subject = "Обявата Ви беше архивирана поради изтичане на срока";
        $body = "Уважаеми представители на {aname},<br>
        Вашата обява със заглавие \"{pname}\" беше автоматично архивирана, 
        тъй като изтече нейният срок на публикуване. <br>
        Ако желаете, можете да я подновите от профила си в платформата.
        ";
        $emailData = [
            '{aname}' => $v['aname'],
            '{pname}' => $v['name_bg'],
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
