<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var yii\widgets\ActiveForm $form
 * @var common\models\User $model
 */
$this->title = 'Signup';
$this->params['breadcrumbs'][] = $this->title;

$store = \app\models\Store::getCurrent();
?>
 

<!-- site-signup --><div class="col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3 col-lg-6 col-lg-offset-3 site-signup">

    <h2 class="block-title"><?= Html::encode($this->title) ?></h2>

    <p class="text-center subheader">Please fill out the following fields to signup:</p>

    <div class="row">
        <div>
            <?php $form = ActiveForm::begin(['id' => 'form-signup',  'options' => ['class' => 'form-horizontal', 'validateOnChange' => false],
                'fieldConfig' => [
            'template' => "{label}\n<div class=\"col-sm-7 col-md-7 col-lg-7\">{input}</div>\n<div class=\"col-sm-7 col-md-7 col-lg-7 col-sm-offset-5 col-md-offset-5 col-lg-offset-5\">{error}</div>",
            'labelOptions' => ['class' => 'col-sm-5 col-md-5 col-lg-5 control-label'],
        ]]); ?>


                <?= $form->field($model, 'first_name') ?>
                <?= $form->field($model, 'last_name') ?>


                <?= $form->field($model, 'email')->input('email') ?>
                <?= $form->field($model, 'enteredPassword')->passwordInput()->label('Password') ?>

                
                <?php if (empty($store)): ?>
                <?= $form->field($model, 'company_name') ?>
                <?= $form->field($model, 'website') ?>
                 <?php endif; ?>

                <?= $form->field($model, 'phone')->input('tel') ?>
                <div class="form-group"><div class="col-sm-7 col-sm-offset-5 col-md-7 col-md-offset-5 col-lg-7 col-lg-offset-5">
                    <?= Html::submitButton('Signup', ['class' => 'btn btn-primary btn-lg']) ?>
                </div></div>
            <?php ActiveForm::end(); ?>
        
    </div>
</div>


<!-- /site-signup --></div>
