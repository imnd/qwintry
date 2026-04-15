<?php
define('SITE_URL', 'ff.qwintry.com');
define('API_KEY', 'YOUR_API_KEY'); //don't forget to set your key!  

$filters = array(
    'status' => 'received',
    'tracking' => 'xxxxxxx',
    'shop' => 'shopName',
    'user_id' => 10,
    'expand' => 'declaration'
); //all filters are optional 
$url = 'http://' . SITE_URL . '/api/incoming/index?' . http_build_query($filters);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . API_KEY));
curl_setopt($ch, CURLOPT_USERAGENT, 'FF API Client 1.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
$response = curl_exec($ch);
curl_close($ch);
var_dump(json_decode($response));
