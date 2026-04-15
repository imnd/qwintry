<?php

namespace app\modules\api;

use Yii;

class ApiModule extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\api\controllers';

    /**
     * (non-PHPdoc)
     * @see \yii\base\Module::init()
     */
    public function init()
    {
        parent::init();

        $user = Yii::$app->user;
        $user->enableSession = $user->enableAutoLogin = false;
        $user->loginUrl = null;

        define('ENDPOINT', 'API');
    }
}