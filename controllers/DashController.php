<?php
namespace app\controllers;

use Yii;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\models\User;

/**
 * Site controller
 */
class DashController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [User::ROLE_STORE_OWNER, User::ROLE_STORE_OPERATOR, User::ROLE_WH_OPERATOR, User::ROLE_ADMIN]
                    ]
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        if (Yii::$app->user->can(User::ROLE_STORE_OWNER) || Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
            return $this->render('store');
        } else if (Yii::$app->user->can(User::ROLE_WH_OPERATOR) || Yii::$app->user->can(User::ROLE_ADMIN)) {
            return $this->render('warehouse');
        }
    }
}