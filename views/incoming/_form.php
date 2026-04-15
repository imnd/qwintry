<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use app\models\File;
use app\models\Logistics;

/* @var $this yii\web\View */
/* @var $model app\models\Incoming */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row">
    <div class="col-md-2 pull-right">
        <?= Html::a('Take a picture', ['site/take-picture'], ['target' => '_blank']) ?>
    </div>
</div>

<div class="incoming-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="form-group">
        <?php
        echo Html::label('Tracking search');
        echo AutoComplete::widget([
            'name' => 'tracking_autocomplete',
            'id' => 'tracking_autocomplete',
            'value' => empty($model->batch) ? '' : $model->batch->name,
            'options' => ['class' => 'form-control'],
            'clientOptions' => [
                'source' => yii\helpers\Url::toRoute("expected-incoming/find"),
                'autoFill'=>true,
                'minLength'=>'4',
                'select' => new JsExpression("function( event, ui ) {
                    $('#incoming-expected_incoming_id').val(ui.item.expected_incoming_id);
                    $('#incoming-shop').val(ui.item.shop);
                    $('#incoming-user_id').val(ui.item.user_id);
                    $('#incoming-store_id').val(ui.item.store_id);
                    $('#incoming-tracking').val(ui.item.tracking);
              }")
            ],
        ]);
        ?>
        <script type="text/javascript">
            <?php $this->registerJs("
            jQuery('#batch_autocomplete').blur(function() {
                if (this.value.length == 0) {
                    $('#shipment-batch_id').val('');
                }
            })");?>
        </script>
    </div>

    <div class="row">
        <div class="col-md-2">
            <?= $form->field($model, 'weight', ['template' => '
            {label}
            <div class="input-group">
                {input}
                <span class="input-group-addon">
                    ' . \app\helpers\UnitsHelper::getLabel('weight') . '
                </span>
            </div>
            {error}{hint}
            '])->textInput(['maxlength' => 5]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'part_number')->textInput() ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'location')->textInput() ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'op_notes')->textInput(['maxlength' => 255]) ?>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'cam_picture_id')->textInput() ?>

            <?php if (!empty($model->packagePhotos)) : ?>
                Package photos: <br />
                <div class="items">
                <?php foreach ($model->packagePhotos as $i => $file) : ?>
                    <div class="col-md-2 item">
                        <div class="thumbnail">
                            <div class="img-container">
                                <?= Html::a(Html::img($file->getImgPreset(File::ROLE_PACKAGE_PHOTO, File::PRESET_THUMB)->getUrl()), $file->getUrl()) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
                <br />
            <?php endif; ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?= $form->field($model, 'tracking')->textInput(['maxlength' => 255]) ?>

    <div class="row">
        <div class="col-md-2">
            <?= $form->field($model, 'expected_incoming_id')->textInput() ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'status')->dropdownList($model->availableStatuses()) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'shop')->textInput(['maxlength' => 255]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-2">
            <?= $form->field($model, 'user_id')->textInput(['maxlength' => 11]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'outgoing_id')->textInput(['maxlength' => 11]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'store_id')->textInput(['maxlength' => 11]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
