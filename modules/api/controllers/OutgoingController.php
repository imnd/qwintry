<?php

namespace app\modules\api\controllers;

use Yii;
use yii\web\ForbiddenHttpException;
use app\models\OutgoingSearch;
use app\models\Outgoing;
use app\models\Address;
use app\models\Logistics;

class OutgoingController extends Controller
{
    public $modelClass = 'app\models\Outgoing';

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
                    $model = new OutgoingSearch(['scenario' => 'api']);
                    return $model->apiSearch(Yii::$app->request->getQueryParams());
                }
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
        if (in_array($action, array('view'))) {
            $request = Yii::$app->request->get();
            $outgoing = Outgoing::findOne($request['id']);
            if (!Yii::$app->user->can(Outgoing::PERM_ADMINISTER) &&
                !Yii::$app->user->can(Outgoing::PERM_UPDATE_OWN, ['item' => $outgoing])) {
                throw new ForbiddenHttpException('Access denied.');
            }
        }
    }

    public function actionCreate()
    {
        $request = Yii::$app->request->post();

        $outgoing = new Outgoing;
        $outgoing->scenario = Outgoing::SCENARIO_API_CREATE;

        $address = new Address;

        if (Yii::$app->user->can(\app\models\User::ROLE_STORE_OPERATOR)) {
            $address->userId = $request['user_id'];
            $outgoing->user_id = $request['user_id'];
        } else {
            $address->userId = Yii::$app->user->id;
            $outgoing->user_id = Yii::$app->user->id;
        }
        if (!($outgoing->load($request, '') && $outgoing->validate())) {
            return $outgoing; // yii rest serializer will output errors 
        }

        $address->method = Logistics::carrierByMethod($outgoing->method);
        if (!($address->load($request, 'address') && $address->validate())) {
            return $address; // yii rest serializer will output errors 
        }
        $address->type = Address::TYPE_OUTGOING;
        $address->storeId = Yii::$app->user->identity->store_id;
        $address->save(false);

        $outgoing->type = Outgoing::TYPE_INCOMING;
        $outgoing->addressId = $address->id;
        $outgoing->save(false);

        return $outgoing;
    }

    /**
     * Handles payment for selected outgoing
     *
     * @param int $id ID of the outgoing
     *
     * @return void
     */
    public function actionPay($id)
    {
        $model = $this->findModel($id);
        if (!$model->saveAsPaid()) {
            throw new yii\base\UserException("Failed to make payment for the outgoing " . $model->id);
        }

        return $model;
    }

    /**
     * Finds the Outgoing model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return Outgoing the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $modelClass = $this->modelClass;
        if ($model = $modelClass::findOne($id)) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}