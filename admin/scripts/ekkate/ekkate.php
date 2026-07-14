#!/usr/bin/env php
<?php

declare(strict_types=1);

use webadmin\App;

require_once __DIR__ . '/../../vendor/autoload.php';

/** @var App $app */
$app = App::init();
$db = $app->db();


$regionFile = json_decode(file_get_contents(__DIR__ . '/ek_obl.json') ?: "", true);
$municipalitiesFile = json_decode(file_get_contents(__DIR__ . '/ek_obst.json') ?: "", true);
$citiesFile = json_decode(file_get_contents(__DIR__ . '/ek_atte.json') ?: "", true);

$regionLastId = $db->one('select region from regions order by region desc limit 1');

$regions = [];
foreach ($regionFile as $r) {
    if (!isset($r['name'])) {
        continue;
    }

    //key value =  oblast 3 letter = name
    $regions[$r['oblast']] = $r['name'];

    ++$regionLastId;

    if (is_null($db->val('select name_bg from regions where name_bg = ?', [ $r['name'] ]))) {
        $db->query('INSERT INTO regions(region, name_bg, name_en) values(?, ?, ?)', [
            $regionLastId,
            $r['name'],
            $r['name_en'],
        ]);
    }
}

//key -> value name => id
$regionsIds = $db->rows('select * from regions')->toArray('name_bg', 'region');
// dd($regionsIds);

$municipalityLastId = $db->one('select municipality from municipalities order by municipality desc limit 1');

foreach ($municipalitiesFile as $m) {
    if (!isset($m['obshtina'])) {
        continue;
    }

    $oblast = substr($m['obshtina'], 0, 3);

    ++$municipalityLastId;
    $region = $regionsIds[$regions[$oblast]] ?? 0;

    if ($region) {
        if (is_null($db->val('select name_bg from municipalities where name_bg = ?', [ $m['name'] ]))) {
            $db->query('INSERT INTO municipalities(municipality, region, name_bg, name_en) values(?, ?, ?, ?)', [
                $municipalityLastId,
                $region,
                $m['name'],
                $m['name_en'],
            ]);
        }
    }
}

//cities
$municipalityIds = $db->rows("
    select CONCAT_WS('-', r.name_bg, m.name_bg) as name, m.municipality
    from municipalities m
    join regions r on m.region = r.region
")
->toArray('name', 'municipality');


$cityLastId = $db->one('select city from cities order by city desc limit 1');

foreach ($citiesFile as $c) {
    if (!isset($c['obshtina_name'])) {
        continue;
    }

     /**
     * @psalm-suppress all
     * @phpstan-ignore-next-line
     */
    $oblast = trim(str_replace('обл.', '', $c['oblast_name']));

    ++$cityLastId;
    $municipality = $municipalityIds[$oblast . '-' . $c['obshtina_name']] ?? 0; // region + obshtina

    if ($municipality) {
        if (
            is_null($db->val(
                'select name_bg from cities where name_bg = ? and municipality = ?',
                [ $c['name'], $municipality ]
            ))
        ) {
            $db->query('INSERT INTO cities(city, municipality, name_bg, name_en) values(?, ?, ?, ?)', [
                $cityLastId,
                $municipality,
                $c['name'],
                $c['name_en'],
            ]);
        }
    }
}
