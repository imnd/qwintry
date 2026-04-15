<?php

$params = require(__DIR__ . '/params.php');

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'i18n' => [
            'translations' => [
                '*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'sourceLanguage' => 'en',
                ],
            ],
        ],
        'session' => [
            'name' => 'ff_' . YII_ENV,
        ],
        'authManager' => [
            'class' => 'yii\rbac\PhpManager',
            'defaultRoles' => ['customer', 'store operator', 'store owner', 'warehouse operator', 'admin']
        ],
        'formatter' => [
            'class' => 'app\components\Formatter'
        ],
        'endicia' => [
            'class' => 'app\components\endicia\Endicia',
            'testMode' => (YII_ENV == 'dev') ? true : false,
        ],
        'qwlogist' => [
            'class' => 'app\components\qwlogistics\QwLogistics',
            'apiKey' => 'VBR-Fm-Qk1EVqz75e_Sxp-LzCISZ2eJt',
            'hubCode' => 'DE1',
            'testMode' => (YII_ENV == 'dev') ? true : false,
        ],
        'currentStore' => [
            'class' => 'app\components\Store'
        ],
        'calculator' => [
            'class' => 'app\components\Calculator'
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api'],
                '<action:(login|about|signup|logout|index|api-docs)>' => 'site/<action>'
            ],
        ],
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'V-itED2DOUjCmVSrO7gOyK3LzoD6yxo0',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        /*'errorHandler' => [
            'errorAction' => 'site/error',
        ],*/
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
            'useFileTransport' => YII_DEBUG ? true : false,
        ],
        'log' => [
            //'flushInterval' => 5,
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\DbTarget',
                    //'exportInterval' => 5,
                    'levels' => ['error', 'warning', 'info'],
                    'except' => ['yii\db\Command::query', 'yii\db\Connection::open', 'application', 'yii\web\Session::open'],
                ],
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'logVars' => [],
                    //'exportInterval' => 5,
                    //'levels' => ['error', 'warning', 'info'],
                    //'category' => ['shipment_*'],
                    //'except' => ['yii\db\Command::query', 'yii\db\Connection::open', 'application', 'yii\web\Session::open'],
                ],
            ],
        ],
        'db' => require(__DIR__ . '/db.php'),
        's3' => [
            'class' => 'app\components\S3',
            'key' => 'AKIAJQUNOMOY6KRNT35A',
            'secret' => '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',
            'bucket' => (YII_ENV == 'dev') ? 'ffqw-dev' : 'ffqw',
        ],
        'image' => [
            'class' => 'yii\image\ImageDriver',
            'driver' => 'Imagick',
        ],
        'photoManager' => [
            'class' => 'app\components\PhotoManager',
            'formats' => [
                'package_photo' => [
                    'thumbnail' => [
                        'width' => 400,
                    ]
                ]
            ]
        ],
        'braintree' => [
            'class' => 'app\components\braintree\Manager',
            'sandbox' => (YII_ENV == 'dev') ? true : false,
            'merchantId' => (YII_ENV == 'dev') ? 'f3tpp9c9723nj6f6' : 'jf63yzjqhrzrh58x',
            'publicKey' => (YII_ENV == 'dev') ? '9hr9tscmbrkj2g6z' : 'mr82h9vtmjvcdkwn',
            'privateKey' => (YII_ENV == 'dev') ? '10ed52e5e8527d6d6424b4e6634540c8' : '4363d2163b36cc8b6a2ea899c87ce409',
        ],
        'payment' => [
            'class' => 'app\components\PaymentManager',
        ],
    ],
    'aliases' => [
        '@privatefiles' => '@app/web/files/private',
    ],
    'params' => $params,
    'modules' => [
        'api' => [
            'class' => '\app\modules\api\ApiModule'
        ],
    ],
];

if (!defined('YII_TEST_ENTRY_FILE')) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = ['class' => 'yii\debug\Module', 'allowedIPs' => ['1']];
}

if (YII_ENV_DEV && !defined('YII_TEST_ENTRY_FILE')) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = ['class' => 'yii\gii\Module', 'allowedIPs' => ['164.177.178.122', '127.0.0.1']];
}

// hide debug for mobile devices
//var_dump(stripos($_SERVER['HTTP_USER_AGENT'], 'mobile'));
if (stripos($_SERVER['HTTP_USER_AGENT'], 'mobile') !== false) {
    $config['modules']['debug']['allowedIPs'] = ['164.177.178.122'];
}

return $config;
