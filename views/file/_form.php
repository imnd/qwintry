<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\File;

/* @var $this yii\web\View */
/* @var $model app\models\File */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="file-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?php if (empty($model->id)): ?>
        <?= $form->field($model, 'fileUpload')->fileInput() ?>
    <?php endif; ?>

    <?= $form->field($model, 'relatedId')->textInput(['maxlength' => 10]) ?>

    <?= $form->field($model, 'role')->dropDownList(File::availableRoles()) ?>

    <?= $form->field($model, 'note')->textInput(['maxlength' => 255]) ?>

    <?= $form->field($model, 'storage')->dropDownList(File::availableStorages()) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
