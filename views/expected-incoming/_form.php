<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use app\models\User;
use app\models\ExpectedIncoming;

use yii\jui\AutoComplete;
use app\widgets\UserAutocomplete;

/* @var $this yii\web\View */
/* @var $model app\models\ExpectedIncoming */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="expected-incoming-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-3">
            <?php if (Yii::$app->user->can(User::ROLE_STORE_OPERATOR) || Yii::$app->user->can(ExpectedIncoming::PERM_UPDATE_ALL)): ?>
                <?= UserAutocomplete::widget(['model' => $model]) ?>
            <?php endif; ?>
        </div>
        <div class="col-md-3">
        <?php if (Yii::$app->user->can(ExpectedIncoming::PERM_UPDATE_ALL)): ?>
            <?= $form->field($model, 'store_id')->textInput(['maxlength' => 11]) ?>
            <?= $form->field($model, 'received')->checkbox() ?>
        <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'tracking')->textInput(['maxlength' => 255]) ?>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">
                    Seller shop
                </label>
                <?php
                echo AutoComplete::widget([
                    'model' => $model,
                    'attribute' => 'shop',
                    'clientOptions' => [
                        'source' => ['Amazon', 'eBay', '6pm', 'Carters', 'Gymboree', 'Ralph Lauren', 'Victoria Secret', 'Gap', 'Disney Store',
                            'Crazy 8', 'The Children\'s Place', 'Levis Store', 'Zappos', 'Nordstrom', 'Timberland', 'Modnique', 'Rue Lala', 'Zulily', 'Ideeli'],
                    ],
                    'options' => ['class' => 'form-control']
                ]);
            ?>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'user_notes')->textarea() ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
