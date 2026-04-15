<?php

namespace app\modules\api\controllers;

use Yii;
use app\models\User;
use app\models\SpecRequest;
use app\models\SpecRequestSearch;
use yii\web\ForbiddenHttpException;

class SpecRequestController extends Controller
{
    public $modelClass = 'app\models\SpecRequest';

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
                    $model = new SpecRequestSearch(['scenario' => 'default']);
                    return $model->search(Yii::$app->request->getQueryParams());
                }
            ],
            'create' => [
                'class' => 'yii\rest\CreateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['create'])) {
            $request = Yii::$app->request->post();
            if (!Yii::$app->user->can(SpecRequest::PERM_CREATE, [
                'relatedType' => $request['relatedType'],
                'relatedId' => $request['relatedId']
            ])) {
                throw new ForbiddenHttpException('Access denied');
            }
        }
        if (in_array($action, ['index'])) {
            $request = Yii::$app->request->get();
            if (!Yii::$app->user->can(SpecRequest::PERM_INDEX, [
                'relatedType' => $request['relatedType'],
                'relatedId' => $request['relatedId']]
            )) {
                throw new ForbiddenHttpException('Access denied');
            }
        }
    }
}
