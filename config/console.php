<?php

Yii::setAlias('@tests', dirname(__DIR__) . '/tests');

$params = require(__DIR__ . '/params.php');
$db = require(__DIR__ . '/db.php');

return [
    'id' => 'basic-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', 'gii'],
    'controllerNamespace' => 'app\commands',
    'modules' => [
        'gii' => 'yii\gii\Module',
    ],
    'components' => [
        'authManager' => [
            'class' => 'yii\rbac\PhpManager',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'formatter' => [
            'class' => 'app\components\Formatter'
        ],
        'endicia' => [
            'class' => 'app\components\endicia\Endicia',
            'testMode' => (YII_ENV == 'dev') ? true : false,
        ],
        'qwlogist' => [
            'class' => 'app\components\qwlogistics\Qwlogistics',
            'testMode' => (YII_ENV == 'dev') ? true : false,
        ],
        'currentStore' => [
            'class' => 'app\components\Store'
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
    ],
    'params' => $params,
];
