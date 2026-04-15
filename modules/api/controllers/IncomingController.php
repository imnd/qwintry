<?php

namespace app\modules\api\controllers;

use app\models\ExpectedIncoming;
use Yii;
use app\models\Incoming;
use app\models\IncomingSearch;
use app\models\User;
use yii\web\ForbiddenHttpException;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\web\BadRequestHttpException;

class IncomingController extends Controller
{
    public $modelClass = 'app\models\Incoming';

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
                    $model = new IncomingSearch(['scenario' => 'api']);
                    return $model->apiSearch(Yii::$app->request->getQueryParams());
                }
            ],
            // admin internal api
            'admin-create' => [
                'class' => 'yii\rest\CreateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'admin-update' => [
                'class' => 'yii\rest\UpdateAction',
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

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['admin-create', 'admin-update'])) {
            if (!Yii::$app->user->can(User::ROLE_ADMIN)) {
                throw new ForbiddenHttpException('Only admins are able to call this method.');
            }
        }
        if (in_array($action, ['view'])) {
            $request = Yii::$app->request->get();
            $incoming = Incoming::findOne($request['id']);
            if (!Yii::$app->user->can(Incoming::PERM_UPDATE_ALL) &&
                !Yii::$app->user->can(Incoming::PERM_VIEW, ['item' => $incoming])) {
                throw new ForbiddenHttpException('Access denied.');
            }
        }
    }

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
     * Loads a particular incoming by ID.
     *
     * @param int $id ID of the expected incoming
     *
     * @throws NotFoundHttpException
     * @return ExpectedIncoming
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