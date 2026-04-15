<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\helpers\UnitsHelper;
use app\models\Logistics;

/* @var $this yii\web\View */
/* @var $model app\models\Item */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="item-form">

    <?php $form = ActiveForm::begin(['enableClientValidation' => false]); ?>

    <div class="row" style="border-bottom:1px solid #999; margin-bottom:20px; margin-top:20px;">
        <div class="col-md-4">
            <div class="form-group">
                <?= Html::label(Yii::t('app', 'Country'), 'country', ['class'=>'control-label']);?>
                <?= Html::dropDownList('Declaration[country]', $country, Logistics::getCountries(), ['class'=>'form-control']);?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <?= Html::label(Yii::t('app', 'Declaration type'), 'declCarrier', ['class'=>'control-label']);?>
                <?= Html::dropDownList('Declaration[declCarrier]', $declMethod, Logistics::getCarriersNames(), ['class'=>'form-control']);?>
            </div>
        </div>
    </div>

    <?php foreach ($items as $i => $model): ?>
        
        <div class="row" style="margin-bottom:20px;">
            <div class="col-md-4">
                <?= $form->field($model, "[$i]descr")->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, "[$i]descrLocal")->textInput(['maxlength' => 255]) ?>
            </div>
        </div>
        <div class="row" style="border-bottom:1px solid #999; margin-bottom: 20px;">
            <div class="col-md-1">
                <?= $form->field($model, "[$i]quantity")->textInput(['maxlength' => 255]) ?>
            </div>
            <div class="col-md-2">
                <?= $form->field($model, "[$i]totalValue", ['template' => '
                {label}  
                    <div class="input-group">
                        <span class="input-group-addon">
                            ' . UnitsHelper::getLabel('currency') . '
                        </span>
                        {input}
                    </div>
                    {error}{hint}
               '])->textInput(['maxlength' => 7]) ?>
            </div>
            <div class="col-md-2">
                <?= $form->field($model, "[$i]totalWeight", ['template' => '
                {label}  
                    <div class="input-group">          
                       {input}
                       <span class="input-group-addon">
                          ' . UnitsHelper::getLabel('weight') . '
                       </span>
                    </div>
                    {error}{hint}
                '])->textInput(['maxlength' => 5]) ?>
            </div>
            <div class="col-md-2">
                <?= $form->field($model, "[$i]url")->textInput(['maxlength' => 255]) ?>
            </div>
        </div>

    <?php endforeach; ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Save items'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
