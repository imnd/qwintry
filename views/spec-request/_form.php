<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\SpecRequest;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\models\SpecRequest */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="spec-request-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data',]
    ]); ?>
    
    <b>Parcel</b>: <?= $model->relatedType . ' #' . $model->relatedId ?>
    <br /><br />

    <?php
    if ($model->isNewRecord) {
        echo $form->field($model, 'customerFile')->fileInput();
    }
    echo $form->field($model, 'customerNotes')->textarea(['rows' => 6]);
    echo $form->field($model, 'type')->dropDownList(SpecRequest::getAvailableTypes(), ['prompt' => '-- Choose request type']);
    if (!$model->isNewRecord) {
        if (Yii::$app->user->can(User::ROLE_WH_OPERATOR)) {
            echo $form->field($model, 'status')->dropDownList(SpecRequest::getAvailableStatuses(), ['prompt' => 'Choose request status']);
        }
        echo $form->field($model, 'notes')->textarea(['rows' => 6]);
        if (Yii::$app->user->can(User::ROLE_WH_OPERATOR)) {
            echo $form->field($model, 'operatorFile')->fileInput();
        }
        if (Yii::$app->user->can(User::ROLE_WH_OPERATOR)) {
            echo $form->field($model, 'handling')->checkbox();
            echo $form->field($model, 'charge')->textInput();
        }
    }
    ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
