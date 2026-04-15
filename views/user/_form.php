<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\User;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->errorSummary($model) ?>

    <div class="row">
      <div class="col-md-2 col-sm-2">
        <?= $form->field($model, 'first_name')->textInput(['maxlength' => 255]) ?>
      </div>
      <div class="col-md-2 col-sm-2">
        <?= $form->field($model, 'last_name')->textInput(['maxlength' => 255]) ?>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3 col-sm-3">
        <?= $form->field($model, 'email')->textInput(['maxlength' => 255]) ?>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 col-sm-3">
        <?= $form->field($model, 'phone')->textInput(['maxlength' => 100]) ?>
      </div>
    </div>

    <?php if (in_array($model->scenario, [User::SCENARIO_STORE_CREATE, User::SCENARIO_ADMIN_CREATE, User::SCENARIO_STORE_UPDATE])): ?>
    <div class="row">
      <div class="col-md-3">
      <?= $form->field($model, 'external_id')->textInput()->hint('You can attach your external system ID to this customer here for later searches.'); ?>
      </div>
    </div>
    <?php endif; ?>


    <?php if ($model->scenario == User::SCENARIO_ADMIN_UPDATE || $model->scenario == User::SCENARIO_ADMIN_CREATE): ?>
    <div class="row">
      <div class="col-md-4 col-sm-4">
        <?= $form->field($model, 'enteredPassword')->textInput(['maxlength' => 255])->label('Password') ?>
      </div>
    </div>


    <div class="row">
      <div class="col-md-4 col-sm-4">
        <?= $form->field($model, 'company_name')->textInput(['maxlength' => 255]) ?>
      </div>
    </div>


    <div class="row">
      <div class="col-md-4 col-sm-4">
        <?= $form->field($model, 'website')->textInput(['maxlength' => 255]) ?>
      </div>
    </div>

    

      <div class="row">
          <div class="col-md-4 col-sm-4">
          <?= $form->field($model, 'store_id')->dropDownList(Arrayhelper::map(\app\models\Store::find()->all(), 'id', 'name'), ['prompt' => '']); ?>
          </div>        
      </div>


      <div class="row">
          <div class="col-md-4 col-sm-4">
          <?= $form->field($model, 'role')->dropDownList(\app\models\User::availableRoles()); ?>
          </div>        
      </div>

      <div class="row">
          <div class="col-md-4 col-sm-4">
          <?= $form->field($model, 'status')->dropDownList(\app\models\User::availableStatuses()); ?>
          </div>
      </div>

   <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
