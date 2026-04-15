<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\models\Order */
/* @var $form yii\widgets\ActiveForm */

$curr = \app\helpers\UnitsHelper::getLabel('currency');
$this->title = Yii::t('app', 'Top up your credit');
$this->params['breadcrumbs'][] = \Yii::t('app', 'Top up your credit');
?>

<?php if (\Yii::$app->user->identity->role != User::ROLE_CUSTOMER_ID) : ?>
    <span class="highlighted"><?= Yii::t('app', 'You top up balance of your store since you are a store operator!') ?></span>
    <br />
<?php endif; ?>

<?php /*if ($needAmount > 0) : ?>
    <?= Yii::t('app', 'Current balance') ?>: <?= $balance ?><?= $curr?>. <?= Yii::t('app', 'You must top up balance for ') ?><?= number_format($needAmount, 2) ?><?= $curr?>:
<?php endif; */ ?>
<br />
<br />

<div class="row">
    <div class="col-md-5">
        <div class="order-form">
            <?php $form = ActiveForm::begin(); ?>
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($model, 'balance_amount') ?>
                    <?php /*if ($needAmount > 0) : ?>
                    <?= $form->field($model, 'balance_amount', ['template'=>'{label}{input}{error}'])->textInput() ?>
                    <h3><?= $curr?><?= $model->balance_amount ?></h3>
                    <?php else : ?>
                    <?= $form->field($model, 'balance_amount', ['template'=>'{label}{input}<span class="with_commission"></span>{hint}{error}'])->textInput() ?>
                    <?php endif; */ ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <h3 style="margin-top:0"  class="amount-with-fees"><?= $curr?><span class="val"></span> <small>with fees (3% + $0.3)</small></h3>
                </div>
            </div>

            <script>
            (function ($) {

                function calculate() {
                    var to_balance = $('#payform-balance_amount').val();
                    if (to_balance.indexOf(',')) {
                        $('#payform-balance_amount').val($('#payform-balance_amount').val().replace(/,/, '.'));
                    }

                    var sum = parseFloat($('#payform-balance_amount').val());
                    var result = sum + 0.3 + (sum * 0.03) + (sum * 0.03 * 0.03);
                    if (result) {
                        $('.amount-with-fees .val').text(result.toFixed(2));
                    } else {
                        $('.amount-with-fees .val').text('');
                    }
                }

                $('#payform-balance_amount').keyup(function() {
                    calculate();    
                });

                calculate();

             })(jQuery);
               
            </script>

            <div class="row">
                <div class="col-md-12">    
                    <?= $form->field($model, 'cc_number')->textInput(['maxlength' => 16]) ?>  
                </div> 
            </div>
            <div class="row">
                <div class="col-md-9">    
                    <?= $form->field($model, 'cc_holder')->textInput() ?>
                </div>    
                <div class="col-md-3">  
                    <?= $form->field($model, 'cvc')->textInput() ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">    
                <?= $form->field($model, 'cc_exp_month')->dropDownList(
                    $model->getMonths(),
                    ['prompt'=>Yii::t('app', 'Choose month')]    // options
                )->label(Yii::t('app', 'Expiration month')); ?>
                </div>       
                <div class="col-md-6">
                <?= $form->field($model, 'cc_exp_year')->dropDownList(
                    $model->getYears(),
                    ['prompt'=>Yii::t('app', 'Choose year')]    // options
                ); ?>
                </div>
             </div>
            <div class="form-group">
                <?= Html::submitButton(Yii::t('app', 'Pay'), ['class' => 'btn btn-success btn-lg']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>   
    <div class="col-md-6">
        <div class="bdr-pay-faq">
            <h3>Частые вопросы:</h3>
            <div class="field field-name-body field-type-text-with-summary field-label-hidden">
                <div class="field-items">
                    <div class="field-item even">
                        <dl>
                            <dt>У меня карта в рублях (гривнах, евро), как оплатить в долларах?</dt>
	                        <dd>Ничего страшного, банк сам сконвертирует любую валюту вашей карты в доллары за незначительный процент.</dd>
	                        <dt>За что берется комиссия?</dt>
	                        <dd class="comission-highlight">Мы не берем никаких комиссий, это комиссия платежной системы за осуществление перевода.</dd>
	                        <dt>Что такое код CVC / CVV?</dt>
	                        <dd class="cvc-highlight">Это три последние цифры номера, который отпечатан на обороте вашей карты на полоске для росписи. <a href="https://www.google.com/search?q=CVC+code&amp;safe=off&amp;rlz=1C1CHFX_enUS437US437&amp;espv=210&amp;es_sm=93&amp;source=lnms&amp;tbm=isch&amp;sa=X&amp;ei=TCSaUqyVEueU4ASS5oCIAQ&amp;ved=0CAkQ_AUoAQ&amp;biw=1440&amp;bih=798" target="blank">Примеры</a></dd>
	                        <dt>Как связаться с поддержкой?</dt>
	                        <dd>В случае каких-то проблем вы всегда можете обращаться к нам :) <a href="<?= Url::to(['site/contact']) ?>">Наши контакты.</a></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
