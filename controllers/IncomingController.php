<?php

namespace app\controllers;

use Yii;
use app\models\Incoming;
use app\models\IncomingSearch;
use app\models\User;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;


/**
 * IncomingController implements the CRUD actions for Incoming model.
 */
class IncomingController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['create', 'index-admin', 'update', 'delete'],
                        'allow' => true,
                        'roles' => [Incoming::PERM_UPDATE_ALL]
                    ],
                    [
                        'actions' => ['index-store'],
                        'allow' => true,
                        'roles' => [User::ROLE_STORE_OPERATOR]
                    ],
                    [
                        'actions' => ['view'],
                        'allow' => true,
                        'matchCallback' => function () {
                            $incoming = Incoming::findOne($_GET['id']);
                            return Yii::$app->user->can(Incoming::PERM_UPDATE_ALL) ||
                            // (Yii::$app->user->can(User::ROLE_STORE_OPERATOR) && Yii::$app->user->identity->store_id == $incoming->store_id) ||
                            Yii::$app->user->can(Incoming::PERM_VIEW, ['item' => $incoming]);
                        },
                    ],
                ]
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Incoming models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new IncomingSearch(['scenario' => 'customer']);
        $dataProvider = $searchModel->customerSearch(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all Incoming models.
     * @return mixed
     */
    public function actionIndexStore()
    {
        $searchModel = new IncomingSearch(['scenario' => 'store']);
        $dataProvider = $searchModel->storeSearch(Yii::$app->request->queryParams);

        return $this->render('index-store', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all Incoming models.
     * @return mixed
     */
    public function actionIndexAdmin()
    {
        $searchModel = new IncomingSearch(['scenario' => 'admin']);
        $dataProvider = $searchModel->adminSearch(Yii::$app->request->queryParams);

        return $this->render('index-admin', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Incoming model.
     * @param string $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Incoming model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Incoming();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            $model->location = 'DOCK';
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing Incoming model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Deletes an existing Incoming model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->status == Incoming::STATUS_STOCK) {
            $model->delete();

            Yii::$app->session->setFlash('success', Yii::t('app', 'Incoming #{id} was successfully deleted!', ['id' => $id]));

        } else {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Incoming #{id} cannot be deleted now!', ['id' => $id]));
        }

        return $this->redirect('/site/index');
    }

    /**
     * Finds the Incoming model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return Incoming the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Incoming::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
