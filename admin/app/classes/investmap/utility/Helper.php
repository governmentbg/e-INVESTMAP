<?php

declare(strict_types=1);

namespace investmap\utility;

class Helper
{
    public static function emailTemplateReplace(
        array $search,
        array $replace,
        string $text,
    ): string {
        return str_replace($search, $replace, $text) . "<br><br> Поздрави,<br>
        Екъпът на Българска агенция за инвестиции<br>
        за контакт с нас по въпроси свързани със системата моля пишете на: <br><br>
        investmap@investbg.government.bg<br><br>
        или се обадете на телефон 02/9855500";
    }

    public static function storeMail(
        \vakata\database\DBInterface $db,
        \vakata\mail\Mail $message,
    ): array {
        $recp = array_filter(
            array_unique(
                array_merge(
                    $message->getTo(true),
                    $message->getCc(true),
                    $message->getBcc(true)
                )
            )
        );
        $db->table('mails')->insert([
            'added' => date('Y-m-d H:i:s'),
            'recipient' => implode(', ', $recp),
            'subject' => $message->getSubject(),
            'content' => (string)$message
        ]);
        return [ 'good' => $recp, 'fail' => [] ];
    }
}
