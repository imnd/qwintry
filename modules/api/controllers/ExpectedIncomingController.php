<?php

namespace app\modules\api\controllers;

use Yii;
use app\models\User;
use app\models\ExpectedIncoming;
use app\models\ExpectedIncomingSearch;
use yii\web\ForbiddenHttpException;
use yii\web\ServerErrorHttpException;
use yii\web\BadRequestHttpException;

class ExpectedIncomingController extends Controller
{
    public $modelClass = 'app\models\ExpectedIncoming';
    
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
                    $model = new ExpectedIncomingSearch(['scenario' => 'api']);
                    return $model->apiSearch(Yii::$app->request->getQueryParams());
                }
            ],
            'create' => [
                'class' => 'yii\rest\CreateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'view' => [
                'class' => 'yii\rest\ViewAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
    }

    /**
     * (non-PHPdoc)
     * @see \yii\rest\ActiveController::checkAccess()
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['create', 'update'])) {
            if (!Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
                throw new ForbiddenHttpException('Only store owner or store operator are able to call this method.');
            }
        }
        if (in_array($action, ['view'])) {
            $request = Yii::$app->request->get();
            $expectedIncoming = ExpectedIncoming::findOne($request['id']);
            if (!Yii::$app->user->can(ExpectedIncoming::PERM_UPDATE_ALL) &&
                !Yii::$app->user->can(ExpectedIncoming::PERM_UPDATE_OWN, ['item' => $expectedIncoming])) {
                throw new ForbiddenHttpException('Access denied');
            }
        }
    }

    /**
     * Updates a particular expected incoming
     * 
     * @param int $id ID of the expected incoming
     * 
     * @throws ServerErrorHttpException
     * @return app\models\ExpectedIncoming
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess('update', $model);
        $model->scenario = 'default';
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        if (!$model->save() && !$model->hasErrors())
            throw new ServerErrorHttpException('Failed to update the object for unknown reason.');
        
        if (!$model->hasErrors()) {
            $model->getBehavior('declaration')->updateDeclaration();
        }

        return $model;
    }

    /**
     * Loads a particular expected incoming by ID.
     * 
     * @param int $id ID of the expected incoming
     * 
     * @throws NotFoundHttpException
     * @return app\models\ExpectedIncoming
     */
    protected function findModel($id)
    {
        $modelClass = $this->modelClass;
        if (!$model = $modelClass::findOne($id)) {
            throw new NotFoundHttpException("Object not found: $id");
        }
        return $model;
    }
}