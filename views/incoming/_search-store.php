<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\IncomingSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="incoming-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index-store'],
        'method' => 'get',
    ]); ?>

    <div class="row">

        <div class="col-md-2">
            <?= $form->field($model, 'id') ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'username') ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'tracking') ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'status')->dropdownList($model->availableStatuses(), ['prompt' => '']) ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'shop') ?>
        </div>

        <div class="col-md-2" style="margin-top:24px">
             <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>

</div>
