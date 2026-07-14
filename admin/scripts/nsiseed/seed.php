#!/usr/bin/env php
<?php

declare(strict_types=1);

use vakata\collection\Collection;
use webadmin\App;

require_once __DIR__ . '/../../vendor/autoload.php';

/** @var App $app */
$app = App::init();
$db = $app->db();

/**
 * README
 * tab1.csv Работна сила - Области, работна сила (хил.), Коефициенти на икономическа активност (%)
 * tab2.csv Заети лица - Области, заети лица (хил.), Коефициенти на заетост (%)
 * tab3.csv Безработни лица - Области, Безработни лица (хил.), Коеф. на безработица (%)
 *  (общо, не взимаме впредвид в т.ч на 15-64)
 * tab4.csv Средна годишна заплата - Области, сума в левове
 * tab5.csv Население - Области, общ брой
 * tab6.csv Висше образование - Области, Висши училища, Записани студенти, Завършили
 */


$regions = Collection::from($db->query("select region, name_bg from regions"))
            ->pluckKeyVal('name_bg', 'region')
            ->toArray();
if (empty($argv[1])) {
    echo "Invalid command \r\n";
    exit(1);
}

$param = $argv[1];

$file = __DIR__ . DIRECTORY_SEPARATOR . $param . ".csv";
if (!file_exists($file)) {
    echo "File not found \r\n";
    exit(1);
}

$nsiData = [];
$missingRegion = $regions;
$keys = [];

if (($handle = fopen($file, "r")) !== false) {
    while (($data = fgetcsv($handle, 1000, ";")) !== false) {
        if ($data == false) {
            continue;
        }

        if ($data[0] == 'region') {
            for ($i = 1; $i < count($data); $i++) {
                $keys[] = $data[$i];
            }
            continue;
        }

        if (isset($regions[$data[0]])) {
            $id = $regions[$data[0]];
            unset($missingRegion[$data[0]]);
        } else {
            $id = 0;
        }

        foreach ($keys as $k => $key) {
            if ($id == 0) {
                continue;
            }
            $value = (int)$data[(int)$k + 1];
            //convert bgn to EUR
            $nsiData[] = [
                'region' => $id,
                'data'  => [
                    'k' => $key,
                    'v' => ($param == 'tab4' ? round($value / 1.99583, 2) : $value)
                ]
            ];
        }
    }
    fclose($handle);
}

foreach ($nsiData as $v) {
    if (
        is_null($db->val('select 1 from nsi where region = ? and k = ?', [
        $v['region'],
        $v['data']['k'] ]))
    ) {
        $db->query("insert into nsi (region, k, v) values(?, ?, ?)", [
            $v['region'],
            $v['data']['k'],
            $v['data']['v'],
        ]);
    } else {
        $db->query("update nsi set v = ? where region = ? and k = ?", [
            $v['data']['v'],
            $v['region'],
            $v['data']['k'],
        ]);
    }
}

echo("missing regions: " . implode(', ', array_keys($missingRegion)));
