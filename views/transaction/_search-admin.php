<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\TransactionSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="transaction-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index-admin'],
        'method' => 'get',
    ]); ?>

    <div class="row">
    <div class="col-md-2">
    <?= $form->field($model, 'user_id') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'store_id') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'outgoing_id') ?>
    </div>

    <div class="col-md-2" style="margin-top:24px">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
    </div>
    </div>

    <?php // echo $form->field($model, 'result') ?>

    <?php // echo $form->field($model, 'outgoing_id') ?>

    <?php // echo $form->field($model, 'note') ?>

    <?php // echo $form->field($model, 'ip') ?>

    <?php // echo $form->field($model, 'create_time') ?>

    

    <?php ActiveForm::end(); ?>

</div>
