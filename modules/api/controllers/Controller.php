<?php

namespace app\modules\api\controllers;

use Yii;

class Controller extends \yii\rest\ActiveController
{
    /**
     * @return []
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => \yii\filters\auth\HttpBearerAuth::className(),
        ];
        return $behaviors;
    }
}