<?php

namespace app\modules\api\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use yii\web\ForbiddenHttpException;
use yii\web\Response;

class UserController extends Controller
{
    public $modelClass = 'app\models\User';
    
    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'index' => [
                'class' => 'yii\rest\IndexAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
                'prepareDataProvider' => function($action) {
                    $model = new UserSearch(['scenario' => 'api']);
                    return $model->apiSearch(Yii::$app->request->getQueryParams());
                }
            ],
            'create' => [
                'class' => 'yii\rest\CreateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
                'scenario' => 'api.create',
            ],
            'update' => [
                'class' => 'yii\rest\UpdateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
                'scenario' => 'api.update',
            ],
            // admin internal api
            'admin-autocomplete' => [
                'class' => 'yii\rest\IndexAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
                'prepareDataProvider' => function($action) {
                    $model = new UserSearch(['scenario' => 'api']);
                    return $model->apiAdminSearch(Yii::$app->request->getQueryParams());
                }
            ],
        ];
    }


    
    /**
     * (non-PHPdoc)
     * @see \yii\rest\ActiveController::checkAccess()
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, array('create', 'update'))) {
            if (!Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
                throw new ForbiddenHttpException('Only store owner or store operator are able to call this method.');
            }
        }

        if (in_array($action, array('admin-autocomplete'))) {
            if (!Yii::$app->user->can(User::ROLE_ADMIN)) {
                throw new ForbiddenHttpException('Only admins are able to call this method.');
            }
        }
    }
}