<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\admin\UserSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index-admin'],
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
        <?= $form->field($model, 'email') ?>
        </div>

        <div class="col-md-2">
        <?= $form->field($model, 'role') ?>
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
