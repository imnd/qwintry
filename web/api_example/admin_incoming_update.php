<?php
define('SITE_URL', 'dev.ff.qwintry.com');
define('API_KEY', '8c45b50594eebcda3d9d7e5c0ac1d4db'); //don't forget to set your key!  

$url = 'http://' . SITE_URL . '/api/incoming/admin-update?id=17';

$data = array(
    'location' => 'zxx1-upd',
);
$data_string = http_build_query($data);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . API_KEY));
curl_setopt($ch, CURLOPT_USERAGENT, 'FF API Client 1.0');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
$response = curl_exec($ch);
curl_close($ch);
print_r($response);
var_dump(json_decode($response));
