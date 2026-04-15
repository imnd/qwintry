<?php

namespace app\controllers;

use Yii;
use app\models\ExpectedIncoming;
use app\models\ExpectedIncomingSearch;
use app\models\User;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * ExpectedIncomingController implements the CRUD actions for ExpectedIncoming model.
 */
class ExpectedIncomingController extends Controller
{
    public function behaviors()
    {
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
                        'actions' => ['index-store'],
                        'allow' => true,
                        'roles' => [User::ROLE_STORE_OPERATOR],
                    ],
                    [
                        'actions' => ['index-admin', 'find'],
                        'allow' => true,
                        'roles' => [User::ROLE_WH_OPERATOR],
                    ],
                    [
                        'actions' => ['index', 'create'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['update', 'delete', 'view'],
                        'allow' => true,
                        'matchCallback' => function () {
                            $expectedIncoming = ExpectedIncoming::findOne($_GET['id']);
                            return Yii::$app->user->can(ExpectedIncoming::PERM_UPDATE_ALL) ||
                            Yii::$app->user->can(ExpectedIncoming::PERM_UPDATE_OWN, ['item' => $expectedIncoming]);
                        },
                    ]
                ],
            ]
        ];
    }

    /**
     * Lists all ExpectedIncoming models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ExpectedIncomingSearch(['scenario' => 'customer']);
        $dataProvider = $searchModel->customerSearch(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionFind($term)
    {
        $q = ExpectedIncoming::find();
        $results = $q->andWhere(['like', 'tracking', $term])->joinWith('store')->joinWith('user')->limit(10)->all();

        $json = [];
        foreach ($results as $r) {
            $json[] = [
                'label' => $r->tracking . ' / ' . $r->store->name . ' / from ' . $r->shop,
                'id' => $r->tracking,
                'tracking' => $r->tracking,
                'shop' => $r->shop,
                'expected_incoming_id' => $r->id,
                'username' => $r->user->username,
                'user_id' => $r->user_id,
                'store_id' => $r->store_id
            ];
        }

        return json_encode($json);
    }

    /**
     * Lists all ExpectedIncoming models.
     * @return mixed
     */
    public function actionIndexStore()
    {
        $searchModel = new ExpectedIncomingSearch(['scenario' => 'store']);
        $dataProvider = $searchModel->storeSearch(Yii::$app->request->queryParams);

        return $this->render('index-store', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all ExpectedIncoming models.
     * @return mixed
     */
    public function actionIndexAdmin()
    {
        $searchModel = new ExpectedIncomingSearch(['scenario' => 'admin']);
        $dataProvider = $searchModel->adminSearch(Yii::$app->request->queryParams);

        return $this->render('index-admin', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ExpectedIncoming model.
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
     * Creates a new ExpectedIncoming model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new ExpectedIncoming();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', Yii::t('app', 'Your expected incoming was successfully created!'));

            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Updates an existing ExpectedIncoming model.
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
     * Deletes an existing ExpectedIncoming model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the ExpectedIncoming model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return ExpectedIncoming the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ExpectedIncoming::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
