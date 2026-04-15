<?php
define('SITE_URL', 'ff.qwintry.com');
define('API_KEY', 'YOUR_API_KEY'); //don't forget to set your key!

$url = 'http://' . SITE_URL . '/api/expected-incoming/create';

$data = array(
    'user_id' => 10, //you should specify ID of user of your store
    'shop' => 'shopName',
    'tracking' => 'xxxxxxx',
    'user_notes' => 'I want to get my incoming ASAP!!!',
);
$data_string = http_build_query($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . API_KEY));
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($ch, CURLOPT_USERAGENT, 'FF API Client 1.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_HEADER, 1);
$response = curl_exec($ch);
curl_close($ch);
var_dump($response);
