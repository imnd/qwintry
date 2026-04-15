<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Transaction */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="transaction-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'store_id')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'amount')->textInput(['maxlength' => 10]) ?>

    <?//= $form->field($model, 'result')->textInput(['maxlength' => 10]) ?>

    <?= $form->field($model, 'outgoing_id')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'note')->textInput(['maxlength' => 255]) ?>

    <?//= $form->field($model, 'ip')->textInput(['maxlength' => 100]) ?>

    <?//= $form->field($model, 'create_time')->textInput(['maxlength' => 10]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
