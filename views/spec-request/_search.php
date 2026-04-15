<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\SpecRequest;

/* @var $this yii\web\View */
/* @var $model app\models\SpecRequestSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="spec-request-search">

    <?php $form = ActiveForm::begin([
        'method' => 'get',
    ]); ?>

    <div class="row">
        <div class="col-md-2">
            <?= $form->field($model, 'relatedType')->dropDownList($relatedTypes) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'relatedId') ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'id') ?>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-2">
            <?= $form->field($model, 'type')->dropDownList($types) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'status')->dropDownList($statuses) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'authorId') ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'store_id')->dropDownList($stores) ?>
        </div>
        <div class="col-md-2" style="margin-top: 24px;">
            <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
            <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <div class="form-group">
        
    </div>

    <?php ActiveForm::end(); ?>

</div>
