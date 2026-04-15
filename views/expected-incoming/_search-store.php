<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ExpectedIncomingSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="expected-incoming-search">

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
    <?= $form->field($model, 'received')->dropdownList([0 => 'No', 1 => 'Yes'], ['prompt' => '']); ?>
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
