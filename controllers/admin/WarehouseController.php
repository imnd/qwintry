<?php

namespace app\controllers\admin;

use Yii;
use app\models\Outgoing;
use app\models\admin\PickJob;
use app\models\admin\PickItem;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * WarehouseController implements the CRUD actions for Outgoing model.
 */
class WarehouseController extends Controller
{
    public $layout = 'warehouse';
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [Outgoing::PERM_ADMINISTER],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $pickJob = PickJob::findOne(['pickerId' => Yii::$app->user->id, 'completed' => 0]);
        $pickMenuItem = $pickJob ? ['label' => 'Continue pick for outgoing', 'url' => ['/admin/warehouse/pick-outgoing']] :
            ['label' => 'Start pick for outgoing', 'url' => ['/admin/warehouse/pick-outgoing-start']];

        return $this->render('index', [
            'items' => [
                ['label' => 'Inventory stickers', 'url' => ['/admin/warehouse/inventory-stickers']],
                ['label' => 'Receive', 'url' => ['/admin/warehouse/receive']],
                ['label' => 'Put away', 'url' => ['/admin/warehouse/putaway']],
                $pickMenuItem,
                ['label' => 'Pick jobs', 'url' => ['/admin/pick-job']],
//                ['label' => 'Special requests', 'url' => ['/admin/warehouse/pick-spec-request']],
//                ['label' => 'Validate location', 'url' => ['/admin/warehouse/validate-location']],
//                ['label' => 'Courier label print', 'url' => ['courier-label']],
//                ['label' => 'Printers setup', 'url' => ['printer-setup']],
                ['label' => 'Main website', 'url' => ['/']],
            ],
        ]);
    }

    public function actionPickOutgoingStart()
    {
        $model = new PickJob(['scenario' => PickJob::SCENARIO_OUTGOING_START]);

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
            return $this->redirect(['pick-outgoing']);
        }

        return $this->render('pick-outgoing-start', [
            'model' => $model
        ]);
    }

    /**
     * Form for assigning Bulk Pack number.
     * This form is shown when picking is done, and this form is shown for every outgoing in the picking job.
     * (so, BP is assigned for every cell)
     * for now, we save BP in location field of outgoing.
     */
    public function actionCellAssignBp()
    {
        if (!empty($_POST)) {
            $outgoing = Outgoing::findOne($_POST['Outgoing']['id']);
            $outgoing->location = $_POST['Outgoing']['location'];
            $outgoing->status = Outgoing::STATUS_PICKED;

            if ($outgoing->save(false)) {
                Yii::$app->session->setFlash('success', strtr('Outgoing #{{id}} location(BP) set to {{location}}', [
                    '{{id}}' => $outgoing->id,
                    '{{location}}' => $outgoing->location,
                ]));
                //$this->refresh();
            } else {

                return $this->render('pick-cell-assign-bp', [
                    'outgoing' => $outgoing,
                    'cell' => $_POST['cell']
                ]);
            }
        }

        $pickJob = PickJob::findOne(['pickerId' => Yii::$app->user->id, 'completed' => 0]);
        $pickItems = PickItem::find()->where(['jobId' => $pickJob->id])->all();
        foreach ($pickItems as $pickItem) {
            if ($pickItem->incoming->outgoing->status != Outgoing::STATUS_PICKED) {
                $outgoing = $pickItem->incoming->outgoing;

                return $this->render('pick-cell-assign-bp', [
                    'outgoing' => $outgoing,
                    'cell' => $pickItem->cell
                ]);
            }
        }

        $pickJob->completed = 1;
        $pickJob->save();

        Yii::$app->session->addFlash('success', 'Done picking!');
        return $this->redirect('index');
    }

    public function actionPickOutgoing()
    {
        if (!empty($_POST)) {

            $pickItem = PickItem::findOne($_POST['PickItem']['id']);

            $pickItem->scenario = PickItem::SCENARIO_PICK;
            $pickItem->load(Yii::$app->request->post());

            if ($pickItem->validate()) {
                $pickItem->picked = 1;
                $pickItem->save();
                return $this->redirect(['pick-outgoing']);
            }
        } else {
            // retrieve next item
            $pickJob = PickJob::findOne(['pickerId' => Yii::$app->user->id, 'completed' => 0]);

            $pickItem = PickItem::find()->where(['jobId' => $pickJob->id, 'picked' => 0])->with('incoming')->one();

            if (empty($pickItem)) {
                $this->redirect(['cell-assign-bp']);
            }
        }

        return $this->render('pick-outgoing-incoming', [
            'pickItem' => $pickItem,
        ]);
    }

    public function actionInventoryStickers()
    {
        $filepath = Yii::getAlias('@runtime') . '/inventory-sticker-counter';
        if (!file_exists($filepath)) {
            file_put_contents($filepath, '');
        }

        if (!empty($_POST)) {
            $codes = [];

            $newStart = $_POST['start_from'] + $_POST['num'];
            for ($i = $_POST['start_from']; $i < $newStart; $i++) {
                $codes[] = $this->formatIncomingSticker($i);
            }

            $mpdf = new \mPDF('', [76.2, 38.1]);
            file_put_contents($filepath, $newStart);

            $mpdf->WriteHTML($this->renderPartial('inventory-stickers-pdf', ['codes' => $codes]));
            $mpdf->Output();
            exit();
        }

        return $this->render('inventory-stickers-form');
    }

    public function formatIncomingSticker($number)
    {
        $prefix = 'FF';
        $number = sprintf('%08d', $number);
        return $prefix . substr($number, 0, 4) . '-' . substr($number, 4);
    }

    /**
     * Receive form.
     * @return mixed
     */
    public function actionReceive()
    {
        $incoming = new \app\models\Incoming;

        if (Yii::$app->request->isAjax) {
            if ($result = 
                   $incoming->load(Yii::$app->request->post())
                && $incoming->validate()
                && $incoming->save()
            )
                $tracking = $incoming->tracking;

            echo json_encode(compact('result', 'tracking'));
            Yii::$app->end();
        }
        return $this->render('receive', [
            'model' => $incoming,
        ]);
    }

    /**
     * PutAway form.
     * @return mixed
     */
    public function actionPutaway()
    {
        $model = new \app\models\admin\PutAwayForm;

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
            return $this->redirect(['putaway']);
        }

        return $this->render('put-away', [
            'model' => $model,
        ]);
    }
}