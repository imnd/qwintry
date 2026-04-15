<?php
use app\helpers\AddrHelper;
use app\models\Logistics;

echo $form->field($model, 'method')->dropdownList(Logistics::getCarriersNames());
?>
<script>
jQuery(function() {
    var changeAddressMethod = function() {
        var method = $('#address-method').val();
        if (method == 'qwair') {
            $('.passport-details,.patronymic-container').slideDown();
        } else {
            $('.passport-details,.patronymic-container').hide();
        }
    }

    $('#address-method').change(changeAddressMethod);

    changeAddressMethod();
});
</script>

<fieldset>
    <h3>Recipient info</h3>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'firstName')->textInput(['maxlength' => 120]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'lastName')->textInput(['maxlength' => 120]) ?>
        </div>
        <div class="col-md-4 patronymic-container">
            <?= $form->field($model, 'patronymic')->textInput(['maxlength' => 60]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4"> 
            <?= $form->field($model, 'phone')->textInput(['maxlength' => 45]) ?>
        </div>
        <div class="col-md-4"> 
            <?= $form->field($model, 'email')->textInput(['maxlength' => 45]) ?>
        </div>
    </div>
</fieldset>

<fieldset><h3>Address details</h3>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'line1')->textInput(['maxlength' => 120]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'line2')->textInput(['maxlength' => 120]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'zip')->textInput(['maxlength' => 16]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'city')->textInput(['maxlength' => 120]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'country')->dropdownList(AddrHelper::countries()) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'state')->textInput(['maxlength' => 120]) ?>
        </div>
    </div>
</fieldset>

<fieldset class="passport-details" id="passport_details">
    <h3>Passport details (for customs info)</h3>
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'passportNumber')->textInput(['maxlength' => 45]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'passportIssueDate')->textInput(['maxlength' => 45]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'passportIssuerInfo')->textInput(['maxlength' => 255]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'passportCountry')->dropdownList(AddrHelper::countries(), ['prompt'=>'']) ?>
        </div>
    </div>
</fieldset>

