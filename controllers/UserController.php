<?php
namespace app\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use app\models\PayForm;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['index-admin'],
                        'allow' => true,
                        'roles' => [User::PERM_ADMINISTER, User::PERM_MANAGE],
                    ],
                    [
                        'actions' => ['autocomplete', 'create'],
                        'allow' => true,
                        'roles' => [User::PERM_ADMINISTER, User::PERM_MANAGE, User::ROLE_STORE_OPERATOR],
                    ],
                    [
                        'actions' => ['index-store'],
                        'allow' => true,
                        'roles' => [User::ROLE_STORE_OPERATOR],
                    ],
                    [
                        'actions' => ['view', 'update'],
                        'allow' => true,
                        'matchCallback' => function () {
                            return Yii::$app->user->can(User::PERM_ADMINISTER) || Yii::$app->user->can(User::PERM_MANAGE) ||
                            Yii::$app->user->can(User::PERM_UPDATE, ['item' => User::findOne($_GET['id'])]);
                        },
                    ],
                    [
                        'actions' => ['profile'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['top-up'],
                        'allow' => true,
                        'roles' => [User::PERM_BALANCE],
                    ],
                    [
                        'actions' => ['delete', 'markdeleted'],
                        'allow' => true,
                        'roles' => [User::PERM_MANAGE],
                    ],
                ],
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
     * Lists all User models.
     * @return mixed
     */
    public function actionIndexStore()
    {
        $searchModel = new UserSearch(['scenario' => 'store']);
        $dataProvider = $searchModel->storeSearch(Yii::$app->request->queryParams);

        return $this->render('index-store', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Lists all User models.
     * @return mixed
     */
    public function actionIndexAdmin()
    {
        $searchModel = new UserSearch(['scenario' => 'admin']);
        $dataProvider = $searchModel->adminSearch(Yii::$app->request->queryParams);

        return $this->render('index-admin', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new User();

        if (Yii::$app->user->can(User::PERM_ADMINISTER)) {
            $model->scenario = User::SCENARIO_ADMIN_CREATE;
        } else {

            $model->scenario = User::SCENARIO_STORE_CREATE;
        }


        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);

    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->can(User::PERM_ADMINISTER)) {
            $model->scenario = User::SCENARIO_ADMIN_UPDATE;
        } elseif (Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
            $model->scenario = User::SCENARIO_STORE_UPDATE;
        } else {
            if ($model->id != Yii::$app->user->id) {
                throw new ForbiddenHttpException('The requested page does not exist.');
            }
            $model->scenario = User::SCENARIO_UPDATE;
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
            ]);
        }
    }

    /**
     * short url user/profile for users
     */
    public function actionProfile()
    {
        return $this->actionUpdate(Yii::$app->user->id);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index-admin']);
    }

    /**
     * Marks an existing User model as deleted.
     * If deactivation is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionMarkdeleted($id)
    {
        // we only allow delete via POST request
        if (!Yii::$app->request->isPost)
            throw new \yii\web\HttpException(400, 'Wrong address.');

        $success = $this->findModel($id)->markAsDeleted();
        if (Yii::$app->request->isAjax) {
            echo json_encode(compact('success'));
            Yii::$app->end();
        } else {
            return $this->redirect(['index-admin']);
        }
    }

    public function actionAutocomplete($term)
    {
        $q = User::find()->where(['like', 'username', $term])->limit(20);

        if (!empty(Yii::$app->user->identity->store_id)) {
            $q->andWhere(['store_id' => Yii::$app->user->identity->store_id]);
        }

        $users = $q->all();

        $r = [];

        Yii::$app->response->format = 'json';
        foreach ($users as $user) {
            $r[] = [
                'label' => $user->username,
                'id' => $user->id,
            ];
        }

        return $r;
    }

    /**
     * Handles top up balance operation
     *
     * @return \yii\web\Response|Ambigous <string, string>
     */
    public function actionTopUp()
    {
        $payForm = new PayForm();
        $request = \Yii::$app->request;
        $price = $request->get('price', 0);
        $balance = \Yii::$app->payment->getCurrentBalance(\Yii::$app->user->identity);
        if ($price > 0 && $balance - $price >= 0) {
            return $this->redirect($request->get('redirectUrl', ['profile']));
        }
        if ($payForm->load($request->post()) && $payForm->validate()) {
            if (\Yii::$app->get('payment')->topUpBalance($payForm)) {
                $redirectUrl = $request->get('redirectUrl', ['profile']);
                return $this->redirect($redirectUrl);
            }
        }
        $needAmount = $price - $balance;
        if ($price) {
            $payForm->balance_amount = $needAmount;
        }
        return $this->render(
            'topUp',
            [
                'model' => $payForm,
                'balance' => $balance,
                'needAmount' => $needAmount,
            ]
        );
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
