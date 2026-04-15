<?php
define('SITE_URL', 'ff.qwintry.com');
define('API_KEY', 'ugUPxD_D3LUCTtzpTnvq5jSppvNXGDU8'); //don't forget to set your key!  


$url =  'http://' . SITE_URL . '/api/incoming/admin-create';
    

$shops = ['Amazon', 'eBay', '6m'];

$data = array ( 
    'user_id' => 10414, //you should specify ID of user of your store
    'shop' => $shops[rand(0, count($shops)-1)],
    'tracking' => 'xxxxxxx' . rand(100000, 900000),
    'status' => 'stock',
    'weight' => (rand(0, 10) . '.' . rand(0, 9)),
    'op_notes' => 'Jeans from Amazon',
    'location' => 'test',
    'part_number' => 'test' . rand(0, 10000000),
    'cam_picture_base64' => base64_encode(file_get_contents(__DIR__ . '/incoming_photo.jpg')),
    'cam_picture_base64_ext' => 'jpg',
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
