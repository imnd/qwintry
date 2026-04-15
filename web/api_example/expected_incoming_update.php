<?php
define('SITE_URL', 'ff.qwintry.com');
define('API_KEY', 'YOUR_API_KEY'); //don't forget to set your key!

$url = 'http://' . SITE_URL . '/api/expected-incoming/update?id=10';

$data = [
    'processed' => 1,
    'declaration' => [
        'country' => 'RU',
        'carrier' => 'qwair',
        'items' => [
            0 => [
                'descr' => 'jeans, shop:amazon.com, asin:AS324244',
                'descrLocal' => 'джинсы мужские',
                'quantity' => 1,
                'totalValue' => 70.8, // line value in USD
                'totalWeight' => 3, // weight in lb
                'url' => 'amazon.com',
            ],
            1 => [
                'descr' => 'iphone 5s, black, 16GB, shop:apple.com',
                'descrLocal' => 'телефон',
                'quantity' => 1,
                'totalValue' => 620, // line value in USD
                'totalWeight' => 2, // weight in lb
                'url' => 'ya.ru',
            ],
        ],
    ],
];
$data_string = http_build_query($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . API_KEY));
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($ch, CURLOPT_USERAGENT, 'FF API Client 1.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_HEADER, 1);
$response = curl_exec($ch);
curl_close($ch);
var_dump($response);
