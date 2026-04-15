<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Hub */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hub-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => 255]) ?>

    <?= $form->field($model, 'code')->textInput(['maxlength' => 50]) ?>

    <?= $form->field($model, 'addr_city')->textInput(['maxlength' => 255]) ?>

    <?= $form->field($model, 'addr_zip')->textInput(['maxlength' => 7]) ?>

    <?= $form->field($model, 'addr_state')->textInput(['maxlength' => 255]) ?>

    <?= $form->field($model, 'pickup')->textInput() ?>

    <?= $form->field($model, 'consolidation')->textInput() ?>

    <?= $form->field($model, 'addr_country')->textInput(['maxlength' => 2]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
