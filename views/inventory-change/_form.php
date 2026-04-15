<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\InventoryChange */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="inventory-change-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'inventory_id')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'qty_change')->textInput() ?>

    <?= $form->field($model, 'create_time')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'update_time')->textInput(['maxlength' => 11]) ?>

    <?= $form->field($model, 'user_id')->textInput(['maxlength' => 11]) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
