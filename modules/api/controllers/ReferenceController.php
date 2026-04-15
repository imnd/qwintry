<?php
/**
 * Created by PhpStorm.
 * User: Cranky4
 * Date: 29.02.2016
 * Time: 12:19
 */

namespace app\modules\api\controllers;

use Yii;
use app\helpers\AddrHelper;
use app\models\Logistics;
use app\models\Outgoing;
use app\models\User;
use yii\helpers\Json;
use yii\web\ForbiddenHttpException;

class ReferenceController extends \yii\web\Controller
{
    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'authenticator' => [
                'class' => \yii\filters\auth\HttpBearerAuth::className(),
            ],
        ];
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['getunits', 'countries', 'delivery-methods'])) {
            if (!(
                   Yii::$app->user->can(User::ROLE_ADMIN)
                || Yii::$app->user->can(User::ROLE_STORE_OWNER)
                || Yii::$app->user->can(User::ROLE_STORE_OPERATOR)
            )) {
                throw new ForbiddenHttpException('Access denied.');
            }
        }
    }

    /**
     * Returns system measure system and currency
     * 
     * @return json
     */
    public function actionGetunits()
    {
        echo json_encode([
            'measureSystem' => Yii::$app->params['measureSystem'],
            'currency' => Yii::$app->params['currency'],
        ]);
        Yii::$app->end();
    }

    /**
     * @throws \yii\base\ExitException
     */
    public function actionCountries()
    {
        echo Json::encode(AddrHelper::countries());
        Yii::$app->end();
    }

    /**
     * @return array
     */
    public function actionDeliveryMethods()
    {
        return Json::encode([
            Logistics::METHOD_EXPRESS => 'USPS Express',
            Logistics::METHOD_PRIORITY => 'USPS Priority',
            Logistics::METHOD_ECOPOST => 'Qwintry Ecopost',
            Logistics::METHOD_QWAIR => 'Qwintry Air',
        ]);
        Yii::$app->end();
    }
}
