<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Invoice */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="invoice-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'type')->textInput(['maxlength' => 50]) ?>

    <?= $form->field($model, 'createTime')->textInput(['maxlength' => 10]) ?>

    <?= $form->field($model, 'updateTime')->textInput(['maxlength' => 10]) ?>

    <?= $form->field($model, 'shipping')->textInput() ?>

    <?= $form->field($model, 'packing')->textInput() ?>

    <?= $form->field($model, 'materials')->textInput() ?>

    <?= $form->field($model, 'consolidation')->textInput() ?>

    <?= $form->field($model, 'specRequests')->textInput() ?>

    <?= $form->field($model, 'securityTape')->textInput() ?>

    <?= $form->field($model, 'insurance')->textInput() ?>

    <?= $form->field($model, 'storage')->textInput() ?>

    <?= $form->field($model, 'other')->textInput() ?>

    <?= $form->field($model, 'total')->textInput() ?>

    <?= $form->field($model, 'dimensions')->textInput(['maxlength' => 50]) ?>

    <?= $form->field($model, 'weight')->textInput() ?>

    <?= $form->field($model, 'operatorId')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'outgoingId')->textInput(['maxlength' => 11]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
