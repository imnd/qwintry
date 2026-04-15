<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\admin\PickJob */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="pick-job-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'pickerId')->textInput() ?>

    <?= $form->field($model, 'type')->textInput(['maxlength' => 100]) ?>

    <?= $form->field($model, 'createTime')->textInput(['maxlength' => 10]) ?>

    <?= $form->field($model, 'completed')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
