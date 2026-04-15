<?php

namespace app\controllers;

use Yii;
use app\models\Store;
use app\models\SpecRequest;
use app\models\SpecRequestSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\models\User;
use yii\helpers\Html;
use Symfony\Component\BrowserKit\Tests\SpecialResponse;

/**
 * SpecRequestController implements the CRUD actions for SpecRequest model.
 */
class SpecRequestController extends Controller
{
    public function behaviors()
    {
        $request = Yii::$app->request;
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['create'],
                        'allow' => true,
                        'matchCallback' => function () use ($request) {
                            return Yii::$app->user->can(SpecRequest::PERM_CREATE, ['relatedType' => $request->get('type'), 'relatedId' => $request->get('relatedId')]);
                        }
                    ],
                    [
                        'actions' => ['view'],
                        'allow' => true,
                        'matchCallback' => function () use ($request) {
                            return Yii::$app->user->can(SpecRequest::PERM_VIEW, ['id' => $_GET['id']]);
                        }
                    ],
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'matchCallback' => function () use ($request) {
                            return Yii::$app->user->can(SpecRequest::PERM_INDEX, ['relatedType' => $request->get('type'), 'relatedId' => $request->get('relatedId')]);
                        }
                    ],
                    [
                        'actions' => ['index-admin'],
                        'allow' => true,
                        'roles' => [User::ROLE_WH_OPERATOR],
                    ],
                    [
                        'actions' => ['update'],
                        'allow' => true,
                        'matchCallback' => function () {
                            return Yii::$app->user->can(SpecRequest::PERM_UPDATE, ['id' => $_GET['id']]);
                        }
                    ],
                    [
                        'actions' => ['delete'],
                        'allow' => true,
                        'matchCallback' => function () {
                            return Yii::$app->user->can(SpecRequest::PERM_DELETE, ['id' => $_GET['id']]);
                        }
                    ]
                ],
            ],
        ];
    }

    /**
     * Lists all SpecRequest models.
     * @return mixed
     */
    public function actionIndex($type, $relatedId)
    {
        $searchModel = new SpecRequestSearch();
        $searchModel->relatedType = $type;
        $searchModel->relatedId = $relatedId;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'type' => $type,
            'relatedId' => $relatedId,
        ]);
    }

    /**
     * Lists all SpecRequest models.
     * @return mixed
     */
    public function actionIndexAdmin()
    {
        $searchModel = new SpecRequestSearch(['scenario' => 'admin']);
        if (isset($_REQUEST['type'])) {
            $searchModel->relatedType = $_REQUEST['type'];
        }
        if (isset($_REQUEST['relatedId'])) {
            $searchModel->relatedId = $_REQUEST['relatedId'];
        }
        $dataProvider = $searchModel->adminSearch(Yii::$app->request->queryParams);
        $relatedTypes = array_merge(
            [0 => 'Any'],
            SpecRequest::getAvailableRelatedTypes()
        );
        $types = array_merge(
            [0 => 'Any'],
            SpecRequest::getAvailableTypes()
        );
        $statuses = array_merge(
            [0 => 'Any'],
            SpecRequest::getAvailableStatuses()
        );

        $stores = array(0 => 'Any');
        foreach (Store::find()->asArray()->all() as $store) {
            $stores[$store['id']] = $store['name'];
        }

        return $this->render('index-admin', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'type' => $searchModel->relatedType,
            'relatedId' => $searchModel->relatedId,
            'relatedTypes' => $relatedTypes,
            'types' => $types,
            'statuses' => $statuses,
            'stores' => $stores,
        ]);
    }

    /**
     * Displays a single SpecRequest model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $operatorFiles = new \yii\data\ActiveDataProvider([
            'query' => $model->getOperatorAttachments()
        ]);
        $customerFiles = new \yii\data\ActiveDataProvider([
            'query' => $model->getCustomerAttachments()
        ]);
        return $this->render('view', [
            'model' => $model,
            'operatorFiles' => $operatorFiles,
            'customerFiles' => $customerFiles,
        ]);
    }

    /**
     * Creates a new SpecRequest model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @param string $type item type
     * @param int $relatedId ID of a related item
     *
     * @return mixed
     */
    public function actionCreate($type, $relatedId)
    {
        $request = Yii::$app->request;
        $model = new SpecRequest();
        $model->relatedId = $request->get('relatedId');
        $model->relatedType = $request->get('type');
        $model->authorId = Yii::$app->user->identity->getId();

        if ($model->load($request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'type' => $type,
                'relatedId' => $relatedId
            ]);
        }
    }

    /**
     * Updates an existing SpecRequest model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->operatorId = Yii::$app->user->identity->getId();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing SpecRequest model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        return $this->redirect(['index', 'type' => $model->type, 'relatedId' => $model->relatedId]);
    }

    /**
     * Finds the SpecRequest model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return SpecRequest the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = SpecRequest::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
