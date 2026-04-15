<?php

namespace app\controllers\admin;

use Yii;
use app\models\Logistics;
use app\models\Outgoing;
use app\models\Invoice;
use app\models\admin\OutgoingSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * OutgoingController implements the CRUD actions for Outgoing model.
 */
class OutgoingController extends Controller
{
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

    /**
     * Lists all Outgoing models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new OutgoingSearch();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $searchModel->search(Yii::$app->request->queryParams),
        ]);
    }

    public function actionPackingList($id)
    {
        $outgoing = $this->findModel($id);
        $mpdf = new \mPDF('', 'a4');

        $mpdf->WriteHTML($this->renderPartial('packing-list', [
            'model' => $outgoing,
        ]));

        $mpdf->Output();
    }

    public function actionEcopostCn23($id)
    {
        $outgoing = Outgoing::findOne($id);
        $form = new \yii\base\DynamicModel(['id']);
        if (!empty($_POST)) {
            $form->addRule('id', 'required')->addRule('id', function ($attr, $params) use ($form, $outgoing) {
                if ($form->id != $outgoing->id) {
                    $form->addError('id', 'Incorrect ID!');
                }
            });
            $form->load($_POST);
            if ($form->validate()) {
                $pdfFile = Yii::$app->qwlogist->getCn23LabelPdf($outgoing->tracking);
                $filename = $outgoing->id . '_' . $outgoing->tracking . '.xls';
                header('Content-type: application/vnd.ms-excel');
                header('Content-Disposition: inline; filename="' . $filename . '"');
                header('Content-Transfer-Encoding: binary');
                header('Accept-Ranges: bytes');
                echo $pdfFile;
                exit();
            }
        }

        return $this->render('cn23-label-form', ['form' => $form, 'outgoing' => $outgoing]);
    }

    public function actionShippingSticker($id)
    {
        $outgoing = Outgoing::findOne($id);

        $mpdf = new \mPDF('', 'a6');
        $mpdf->WriteHTML($this->renderPartial('shipping-sticker', [
            'model' => $outgoing,
        ]));

        $mpdf->Output();
    }

    public function actionShippingLabel($id)
    {
        //try {
        $outgoing = Outgoing::findOne($id);
        $form = new \yii\base\DynamicModel(['id']);

        if (!empty($_POST)) {

            $form
                ->addRule('id', 'required')
                ->addRule('id', function ($attr, $params) use ($form, $outgoing) {
                    if ($form->id != $outgoing->id) {
                        $form->addError('id', 'Incorrect ID!');
                    }
                })
                ->load($_POST);

            if ($form->validate()) {
                if (empty($outgoing->shipping_label_file)) {
                    try {
                        // USPS methods
                        if (in_array($outgoing->method, [Logistics::METHOD_EXPRESS, Logistics::METHOD_PRIORITY])) {

                            $result = Yii::$app->endicia->getLabelAndSave($id);

                            if (!empty($result['trackingNumber'])) {
                                $outgoing->tracking = $result['trackingNumber'];
                                $outgoing->invoice_shipping = $result['postageCost'];
                                $outgoing->shipping_label_file = $result['file'];
                                $outgoing->status = Outgoing::STATUS_SENT;
                                $outgoing->save(false);
                            }
                        // Ecopost and Qwintry Air
                        } else {
                            $tracking = Yii::$app->qwlogist->exportOrder($outgoing, $outgoing->store->getApiKey());
                            $pdfFile = Yii::$app->qwlogist->getLabelPdf($tracking);
                            $pdfDir = \Yii::getAlias(Yii::$app->params['privateFileDir']) . '/qwair_labels';
                            \yii\helpers\FileHelper::createDirectory($pdfDir, 0777);
                            $labelFilePath = "$pdfDir/$tracking.pdf";
                            file_put_contents($labelFilePath, $pdfFile);

                            $outgoing->tracking = $tracking;
                            $outgoing->shipping_label_file = $labelFilePath;
                            $outgoing->status = Outgoing::STATUS_SENT;
                            $outgoing->save(false);
                        }
                    } catch (\Exception $e) {
                        Yii::$app->session->setFlash('error', $e->getMessage());
                        return $this->render('shipping-label-form', ['form' => $form, 'outgoing' => $outgoing]);
                    }
                }
                $this->redirect(['/outgoing/download-label', 'id' => $id]);
            }
        }

        return $this->render('shipping-label-form', compact('form', 'outgoing'));
    }

    public function actionInvoice($id)
    {
        $outgoing = $this->findModel($id);
        $outgoing->scenario = Outgoing::SCENARIO_ADMIN_INVOICE;
        $calc = \Yii::$app->calculator;

        $outgoing->invoice_other = $outgoing->invoice_other ?: 0;
        $outgoing->invoice_storage = $calc->outgoingStorage($outgoing);
        $outgoing->invoice_spec_requests = $calc->outgoingSpecRequests($outgoing);
        $outgoing->invoice_consolidation = $calc->outgoingConsolidation($outgoing);

        //$outgoing->invoice_materials = $calc->materialsByDimensions($outgoing->dimensions);

        if ($outgoing->invoice_paid) {
            Yii::$app->session->setFlash('warning', 'This invoice is already paid! Don\'t forget to remove old transaction before submitting new invoice!');
        }

        if ($outgoing->load(Yii::$app->request->post()) && $outgoing->validate()) {
            $params = (object)$_POST[$outgoing->formName()];

            $result = \Yii::$app->calculator->calculateTotal([
                'consolidation' => $params->invoice_consolidation,
                'method' => $params->method,
                'dimensions' => $params->dimensions,
                'country_code' => $outgoing->address->country,
                'zip' => $outgoing->address->zip,
                'weight' => $params->weight,
                'spec_requests' => $params->invoice_spec_requests,
                'storage' => $params->invoice_storage,
                'materials' => $params->invoice_materials,
                'packing' => $params->invoice_packing,
                'security_tape' => $params->security_tape,
                'insurance' => $params->insurance,
                'other' => $params->invoice_other,
                'items_value' => $params->items_value,
                'store_id' => $params->store_id,
                'address_id' => $params->addressId,
            ]);

            // for store invoices, we can put balance to negative.
            // for customer invoices - we do not allow to do that.
            if ($outgoing->autoCharge) {
                $transaction = new \app\models\Transaction([
                    'store_id' => $outgoing->store_id,
                    'outgoing_id' => $outgoing->id,
                    'note' => 'Invoice for outgoing #' . $outgoing->id,
                    'user_id' => $outgoing->user_id,
                    'amount' => '-' . $result['total']
                ]);

                if ($transaction->save()) {
                    $outgoing->invoice_paid = 1;
                }
                Yii::$app->session->addFlash('success', Yii::t('app', '{amount} was deducted from alance and outgoing can be shipped now!', ['amount' => $result['total']]));
                $outgoing->status = Outgoing::STATUS_INVOICE_PAID;
            } else {
                $outgoing->invoice_paid = 0;
                $outgoing->status = Outgoing::STATUS_INVOICE_CREATED;
                Yii::$app->session->addFlash('warning', 'Customer didnt have enough balance (or the autocharge flag is unchecked) so the invoice is not paid, put it to waiting area!');
            }

            if (!empty($outgoing->storeInvoiceId)) {
                $invoice = $outgoing->storeInvoice;
            } else {
                $invoice = new Invoice;
            }
            $invoice->shipping = $result['shipping'];
            $invoice->packing = $result['packing'];
            $invoice->materials = $result['materials'];
            $invoice->securityTape = $result['security_tape'];
            $invoice->storage = $result['storage'];
            $invoice->specRequests = $result['spec_requests'];
            $invoice->consolidation = $result['consolidation'];
            $invoice->other = $result['other'];
            $invoice->insurance = $result['insurance'];
            $invoice->total = $result['total'];
            $invoice->weight = $params->weight;
            $invoice->dimensions = $params->dimensions;
            $invoice->operatorId = Yii::$app->user->id;
            $invoice->outgoingId = $outgoing->id;

            $invoice->save();

            $outgoing->storeInvoiceId = $invoice->id;
            $outgoing->baseInvoiceId = $outgoing->storeInvoiceId;
            if (isset($result['shipping_internal']))
                $outgoing->shipping_internal_cost = $result['shipping_internal'];

            $outgoing->save();

            \Yii::$app->session->addFlash('success', Yii::t('app', 'Invoice for #{id} was successfully created!', ['id' => $outgoing->id]));
            return $this->refresh();
        }

        return $this->render('invoice', [
            'model' => $outgoing,
        ]);
    }

    public function actionInvoiceCalculate()
    {
        \Yii::$app->response->format = 'json';

        try {
            $result = \Yii::$app->calculator->calculateTotal($_GET);
        } catch (\Exception $e) {
            \Yii::$app->response->setStatusCode(500);
            return [
                'error' => 1,
                'errorMessage' => $e->getMessage()
            ];
        }

        return $result;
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
        if (($outgoing = Outgoing::findOne($id)) !== null) {
            return $outgoing;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
