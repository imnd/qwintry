<?php

namespace app\controllers;

use Yii;
use app\models\Outgoing;
use app\models\Incoming;
use app\models\OutgoingSearch;
use app\models\User;
use app\models\Invoice;
use app\models\Address;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use app\models\Transaction;

/**
 * OutgoingController implements the CRUD actions for Outgoing model.
 */
class OutgoingController extends Controller
{
    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'upload' => [
                'class' => 'devgroup\dropzone\UploadAction',
                'upload'=>'files/private/passport',
            ],
        ];
    }

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['create', 'index', 'upload'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['index-admin'],
                        'allow' => true,
                        'roles' => [Outgoing::PERM_ADMINISTER]
                    ],
                    [
                        'actions' => ['index-store'],
                        'allow' => true,
                        'roles' => [User::ROLE_STORE_OPERATOR, Outgoing::PERM_ADMINISTER]
                    ],
                    [
                        'actions' => ['pay'],
                        'allow' => true,
                        'matchCallback' => function () {
                            return Yii::$app->user->can(Outgoing::PERM_PAY, ['outgoing' => Outgoing::findOne($_GET['id'])]);
                        },
                    ],
                    [
                        'actions' => ['view', 'update', 'items-update', 'items-view', 'download-label', 'delete', 'invoice-view'],
                        'allow' => true,
                        'matchCallback' => function () {
                            return Yii::$app->user->can(Outgoing::PERM_ADMINISTER) ||
                            Yii::$app->user->can(Outgoing::PERM_UPDATE_OWN, ['item' => Outgoing::findOne($_GET['id'])]);
                        },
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

    public function actionDownloadLabel($id)
    {
        $outgoing = Outgoing::findOne($id);

        $filename = $outgoing->id . '_' . $outgoing->tracking . '.pdf';
        header('Content-type: application/pdf');
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Content-Transfer-Encoding: binary');
        header('Accept-Ranges: bytes');
        @readfile(Yii::getAlias($outgoing->shipping_label_file));
        exit();
    }

    /**
     * Lists all Outgoing models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new OutgoingSearch(['scenario' => 'customer']);
        $dataProvider = $searchModel->customerSearch(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionIndexAdmin()
    {
        $searchModel = new OutgoingSearch(['scenario' => 'admin']);
        $dataProvider = $searchModel->adminSearch(Yii::$app->request->queryParams);

        return $this->render('index-admin', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionIndexStore()
    {
        $searchModel = new OutgoingSearch(['scenario' => 'store']);
        $dataProvider = $searchModel->storeSearch(Yii::$app->request->queryParams);

        return $this->render('index-store', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Outgoing model.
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
     * Handles payment for selected outgoing
     *
     * @param int $id ID of the outgoing
     *
     * @return void
     */
    public function actionPay($id)
    {
        $outgoing = $this->findModel($id);

        if (!$outgoing->saveAsPaid()) {
            throw new \Exception("Couldnt pay the outgoing invoice!");
        }

        \Yii::$app->session->setFlash('success', \Yii::t('app', 'Outgoing {id} was paid, ${amount} was charged from balance!', ['id' => $outgoing->id, 'amount' => $outgoing->storeInvoice->total]));
        
        return $this->redirect(['view', 'id' => $id]);
    }

    /**
     *
     * @param unknown $id
     * @return Ambigous <string, string>
     */
    public function actionInvoiceView($id)
    {
        return $this->render('invoice-view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Outgoing model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $outgoing = new Outgoing;

        if (Yii::$app->user->can(Outgoing::PERM_ADMINISTER)) {
            $outgoing->scenario = Outgoing::SCENARIO_ADMIN_CREATE;
        } else if (Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
            $outgoing->scenario = Outgoing::SCENARIO_STORE_CREATE;
        } else {
            $outgoing->scenario = Outgoing::SCENARIO_CREATE;
        }

        $address = new Address;
        if ($outgoing->load(Yii::$app->request->post()) && $address->load(Yii::$app->request->post())) {
            $outgoing->type = Outgoing::TYPE_INCOMING;
            if ($outgoing->scenario == Outgoing::SCENARIO_CREATE) {
                $outgoing->user_id = Yii::$app->user->id;
                $address->userId = Yii::$app->user->id;
            }
 
            if ($outgoing->scenario == Outgoing::SCENARIO_STORE_CREATE || $outgoing->scenario == Outgoing::SCENARIO_ADMIN_CREATE) {
                $address->userId = $outgoing->user_id;
            }

            if ($outgoing->validate() && $address->validate()) {
                $address->type = Address::TYPE_OUTGOING;
                $address->storeId = $outgoing->store_id = Yii::$app->user->identity->store_id;
                $address->save(false);
                $outgoing->addressId = $address->id;

                $outgoing->save(false);
                Yii::$app->session->setFlash('success', Yii::t('app', 'Your outgoing #{id} was successfully created!', ['id' => $outgoing->id]));

                return $this->redirect(['view', 'id' => $outgoing->id]);
            }
        }
        if ($address->getErrors()) {
            Yii::$app->session->setFlash('error', print_r($address->getErrors(), 1));
        }
        // retrieve the incoming
        $incomings = $outgoing->getAvailableIncoming(isset($_GET['uid']) ? $_GET['uid'] : null);
        if (!empty($_GET['uid'])) {
            $outgoing->user_id = (int)$_GET['uid'];
        }

        return $this->render('create', [
            'model' => $outgoing,
            'address' => $address,
            'incomings' => $incomings
        ]);
    }

    /**
     * Updates an existing Outgoing model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param string $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $outgoing = $this->findModel($id);

        $outgoing->scenario = (Yii::$app->user->can(Outgoing::PERM_ADMINISTER)) ? Outgoing::SCENARIO_ADMIN_UPDATE : Outgoing::SCENARIO_UPDATE;

        $address = $outgoing->address;
        if (
               $outgoing->load(Yii::$app->request->post())
            && $address->load(Yii::$app->request->post())
            && $outgoing->save()
            && $address->save()
        ) {
            return $this->redirect(['view', 'id' => $outgoing->id]);
        } else {
            $outgoing->inventorySelected = $outgoing->getInventoryIdQtyPairs();
            $outgoing->incomingSelected = Incoming::find()
                ->where(['outgoing_id' => $outgoing->id])
                ->select('id')
                ->column();

            // retrieve the incomings
            $incomings = $outgoing->getAvailableIncoming();
            return $this->render('update', [
                'model' => $outgoing,
                'address' => $outgoing->address,
                'incomings' => $incomings
            ]);
        }
    }

    /**
     * Deletes an existing Outgoing model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->status == Outgoing::STATUS_CREATED) {
            $model->delete();

            Yii::$app->session->setFlash('success', Yii::t('app', 'Your outgoing #{id} was successfully deleted, 
              incoming packages status set to "in stock"!', ['id' => $id]));
        } else {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Outgoing #{id} cannot be deleted now!', ['id' => $id]));
        }

        return $this->redirect('/site/index');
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
        if (($model = Outgoing::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
