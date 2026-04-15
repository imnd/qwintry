<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

use yii\widgets\ActiveForm;
use app\models\Inventory;
use app\models\Outgoing;
use app\models\Incoming;
use app\models\User;
use app\helpers\UnitsHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */
/* @var $form yii\widgets\ActiveForm */

$curr = UnitsHelper::getLabel('currency');
?>

<script type="text/javascript">
<?php $this->registerJs('window["store_settings"]=' . \yii\helpers\Json::encode(unserialize($model->store->settings)), \yii\web\View::POS_HEAD); ?>
    <?php $this->registerJsFile('/js/invoice.js', ['depends' => [yii\web\JqueryAsset::className()]]); ?>
    </script>

<div class="outgoing-invoice-form">

    <?php $form = ActiveForm::begin(); ?>
    <?= $form->errorSummary($model) ?>
        <p>Store: <b><?= e($model->store->name) ?></b> <?= $curr?><?= $model->store->balance ?></p>
        <p>Customer: <b><?= e($model->user->username) ?></b></p>
        <p>Autocharge: <b><?= Yii::$app->formatter->asBoolean($model->autoCharge) ?></b></p>

        <div class="col-md-6">
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'dimensions')->textInput()->hint('Example: 24x8x12') ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'weight')->textInput() ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'invoice_packing')->textInput() ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'invoice_materials')->textInput() ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'invoice_other')->textInput() ?>
                </div>
            </div>

            <div class="" style="display:none">
                <!-- HIDDEN VALUES FOR JS CODE -->
                <?= $form->field($model, 'id') ?>
                <input type="textfield" id="outgoing-addr_country" value="<?= $model->address->country ?>" />
                <input type="textfield" id="outgoing-addr_zip" value="<?= $model->address->zip ?>" />
                <?= $form->field($model, 'addressId') ?>
                <?= $form->field($model, 'method') ?>
                <?= $form->field($model, 'store_id') ?>
                <?= $form->field($model, 'invoice_spec_requests') ?>
                <?= $form->field($model, 'invoice_storage') ?>
                <?= $form->field($model, 'invoice_consolidation') ?>
                <?= $form->field($model, 'security_tape') ?>
                <?= $form->field($model, 'insurance') ?>
                <?= $form->field($model, 'items_value') ?>
            </div>

            <h2>Invoice for <span id="inv-weight">0</span><?= UnitsHelper::getLabel('weight', true)?></h2>
            <table>
                <tr><td>Shipping (<?=$model->method ?>): </td><td><?= $curr?><span id="inv-shipping">0</span></td></tr>
                <tr><td>Packing service: </td><td><?= $curr?><span id="inv-packing">0</span></td></tr>
                <tr><td>Packing materials: </td><td><?= $curr?><span id="inv-materials">0</span></td></tr> 
                <tr><td>Consolidation: </td><td><?= $curr?><span id="inv-consolidation">0</span></td></tr>
                <tr><td>Spec requests: </td><td><?= $curr?><span id="inv-spec-requests">0</span></td></tr>
                <tr><td>Security tape: </td><td><?= $curr?><span id="inv-security-tape">0</span></td></tr>
                <tr><td>Insurance: </td><td><?= $curr?><span id="inv-insurance">0</span></td></tr>
                <tr><td>Storage: </td><td><?= $curr?><span id="inv-storage">0</span></td></tr>
                <tr><td>Other: </td><td><?= $curr?><span id="inv-other">0</span></td></tr>
                <tr><td>Total: </td><th><?= $curr?><span id="inv-total">0</span></th></tr>
            </table> 

            <h3>Shipping profit calculation</h3>
            <table>
                <tr><td>Shipping (retail)</td><td><?= $curr?><span id="calc-shipping-retail">0</span></td></tr>
                <tr><td>Shipping (invoiced)</td><td><?= $curr?><span id="calc-shipping-invoiced">0</span></td></tr>
                <tr><td>Internal </td><td><?= $curr?><span id="calc-shipping-internal">0</span></td></tr>
            </table>

            <div class="form-group">
                <?= Html::submitButton( Yii::t('app', 'Submit invoice'), ['class' => 'btn btn-success'] ) ?>
            </div>
        </div>

        <div class="col-md-4 col-md-offset-1"></div>

    <?php ActiveForm::end(); ?>

</div>
