<?php
define('SITE_URL', 'ff.qwintry.com');
define('API_KEY', 'YOUR_API_KEY'); //don't forget to set your key!

$url = 'http://' . SITE_URL . '/api/outgoing/create';

$data = array(
    'user_id' => 6,
    'incomingSelected' => [9, 11],
    'remove_invoices' => 1,
    'security_tape' => 1,
    'insurance' => 0,
    'autoCharge' => 1,
    'user_notes' => 'I want to get my package received ASAP!!!',
    'method' => 'qwair',
    'address' => [
        'firstName' => 'Andrew',
        'lastName' => 'Andreew',
        'patronymic' => 'Andreewich', 
        'phone' => '+79999999999',
        'email' => 'customer@email.com',
        'line1' => 'ул Новоморская д. 22 кв. 18', 
        'line2' => '', 
        'zip' => '630056', 
        'country' => 'RU', 
        'city' => 'Novosibirsk', 
        'passportNumber' => '343289173423',
        'passportIssueDate' => '17.04.2023',
        'passportFiles' => [
            [
                'base64Extension' => 'pdf',
                'base64Data' => base64_encode(file_get_contents(__DIR__ . '/passportscan1.pdf')),
            ],
            [
                'base64Extension' => 'png',
                'base64Data' => base64_encode(file_get_contents(__DIR__ . '/passportscan2.png')),
            ],
        ],
      ]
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
