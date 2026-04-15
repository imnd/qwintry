<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\IncomingSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="incoming-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index-admin'],
        'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-md-2">
            <?= $form->field($model, 'id') ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'status')->dropdownList($model->availableStatuses(), ['prompt' => '']) ?>
        </div>

        <div class="col-md-1">
            <?= $form->field($model, 'weight') ?>
        </div>  

        <div class="col-md-1">
            <?= $form->field($model, 'username') ?>
        </div>  

        <div class="col-md-2">
            <?= $form->field($model, 'tracking') ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'shop') ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'store_id') ?>
        </div>

    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
