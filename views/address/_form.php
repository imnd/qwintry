<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Address */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="address-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $this->render('_fields', ['form' => $form, 'model' => $model]) ?>

    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'userId')->textInput(['maxlength' => 11]) ?>
        </div>

        <div class="col-md-3">
            <?= $form->field($model, 'storeId')->textInput(['maxlength' => 11]) ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
