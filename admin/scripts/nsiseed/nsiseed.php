#!/usr/bin/env php
<?php

declare(strict_types=1);

use webadmin\App;

require_once __DIR__ . '/../../vendor/autoload.php';

/** @var App $app */
$app = App::init();
$db = $app->db();


$regions = $db->all('select region, name_bg 
    from regions 
    where region not in (select distinct region from nsi)');

$nsi = [
    'availability_of_personnel_bg' =>   'В региона е налице стабилна наличност на технически кадри с опит в 
    машиностроенето, електрониката и логистиката, благодарение на близостта до 
    професионални гимназии и технически университети. Съществува недостиг на високоспециализирани
     ИТ специалисти, като такива обикновенно се привличат от столицата или чрез дистанционна работа. 
     Работната сила в района е ценена заради своята квалификация и конкурентоспособни трудови разходи.',
    'availability_of_personnel_en' => 'В региона е налице стабилна наличност на технически кадри с опит в 
    машиностроенето, електрониката и логистиката, благодарение на близостта до 
    професионални гимназии и технически университети. Съществува недостиг на високоспециализирани
     ИТ специалисти, като такива обикновенно се привличат от столицата или чрез дистанционна работа. 
     Работната сила в района е ценена заради своята квалификация и конкурентоспособни трудови разходи.',
    'average_annual_salary' => 9375,
    'economic_activity_coefficient' =>  73.2,
    'employed_persons' =>   132450,
    'enrolled_students' =>  12480,
    'graduate_students' =>  2910,
    'higher_education' =>   3,
    'labor_force' =>    135670,
    'occupancy_rate' => 68.1,
    'population_district' =>    234120,
    'unemployed_persons' => 13220,
    'unemployment_rate' =>  9.1
];

foreach ($regions as $r) {
    foreach ($nsi as $k => $v) {
        $db->query("INSERT INTO nsi(region, k, v) VALUES(?, ?, ?)", [
            $r['region'],
            $k,
            $v
        ]);
    }
}
