<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\OutgoingSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="outgoing-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index-admin'],
        'method' => 'get',
    ]); ?>

    <div class="row">
    <div class="col-md-2">
    <?= $form->field($model, 'id') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'user_id') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'store_id') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'status')->dropdownList($model->availableStatuses(), ['prompt' => '']) ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'tracking') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'addrLine1') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'addrCity') ?>
    </div>

    <div class="col-md-2">
    <?= $form->field($model, 'addrCountry')->dropdownList(\app\helpers\AddrHelper::countries(), ['prompt' => '']) ?>
    </div>

    </div>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
