<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;

use yii\widgets\ActiveForm;
use app\models\Inventory;
use app\models\Outgoing;
use app\models\Incoming;
use app\models\Item;
use app\models\User;
use app\helpers\UnitsHelper;
use app\models\Logistics;

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="outgoing-form">
    <?php if (in_array($model->scenario, [Outgoing::SCENARIO_ADMIN_CREATE, Outgoing::SCENARIO_STORE_CREATE])): ?>
        <?php 
            if (!empty($_GET['uid'])) {
                $q = User::find()->where(['id' => $_GET['uid']]);
                if ($model->scenario == Outgoing::SCENARIO_STORE_CREATE) {
                    $q->andWhere(['store_id' => Yii::$app->user->identity->store_id]);
                }
                $account = $q->one();
            }
            if (!empty($account)) {
                $address->firstName = $account->first_name;
                $address->lastName = $account->last_name;
                $address->email = $account->email;
                $address->phone = $account->phone;
            }
        ?>
        Create outgoing on behalf of user:
        <div class="row">
            <div class="col-md-2">
                <input type="textfield" class="form-control" id="uid" placeholder="Enter user id" />
            </div>
            <div>
                <a class="btn btn-default" onclick="window.location = '/outgoing/create?uid='+$('#uid').val()">Go</a>
            </div>
        </div>
        <?php if (!empty($account)): ?>
            <div class="row">
                <div class="col-md-12">
                    <span class="bg-warning"><b>Selected customer:</b> <?= e($account->username) ?></span>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php $form = ActiveForm::begin(); ?>

    <fieldset>
        <?php
        $opts = [];
        $incomingIds = [];
        foreach ($incomings as $incoming) {
            $incomingIds[] = $incoming->id;
            $opts[$incoming->id] = "#{$incoming->id} / {$incoming->tracking} / {$incoming->weight}" . UnitsHelper::getLabel('weight') . " / {$incoming->shop}";
            if ($declMethod = $incoming->getDeclCarrier()) {
                $opts[$incoming->id] .= " / $declMethod";
            }
        }
        // mass get statuses of corresponding
        $declStatuses = Item::getDeclStatuses($incomingIds, \app\models\Declaration::OWNER_TYPE_INCOMING);

        echo $form->field($model, 'incomingSelected')->checkboxList($opts, ['item'=>function ($index, $label, $name, $checked, $value) use ($declStatuses) {
            if ($emptyDecl = empty($declStatuses[$value])) {
                $label .= ' / ' . Html::a('<small class="text-danger">' . \Yii::t('app', 'Fill in the declaration') . '</small>', [
                    'item/update',
                    'parentType' => 'incoming',
                    'parentId' => $value
                ]);
                $class  = 'text-muted';
            } else {
                $label .= ' / ' .  Html::a('<small class="text-success">' . $declStatuses[$value]['cnt'] . ' lines on ' . UnitsHelper::getLabel('currency') . $declStatuses[$value]['totalValue'] . '</small>', [
                    'item/update',
                    'parentType' => 'incoming',
                    'parentId' => $value
                ]);
                $class = '';
            }
            return '<div class="'. $class .'">' . Html::checkbox($name, $checked, [
               'value' => $value,
               'label' => $label,
               'disabled' =>  $emptyDecl,
            ]) . '</div>';
        }])->label('Incomings to consolidate');
        echo Html::error($model, 'declarations', ['class'=>'text-danger']);
        ?>
    </fieldset>

    <fieldset>
        <legend>Delivery details</legend>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($model, 'method')->dropDownList(Logistics::getMethodNames());?>
            </div>
        </div>

        <script>
            $(function() {
                var changeAddressMethod = function() {
                    if ($('#outgoing-method').val()==='qwair') {
                        $('.delivery, .passport-scans').slideDown();
                    } else {
                        $('.delivery, .passport-scans').hide();
                    }
                }
                $('#outgoing-method').change(changeAddressMethod);
                changeAddressMethod();
            });
        </script>

        <div class="delivery">
            <?= $form->field($model, 'deliveryType')->radioList(Logistics::getDeliveryTypes())?>
            <?= $form->field($model, 'deliveryPickup')->dropDownList($model->getLocationsList(), ['prompt' => ''])?>
        </div>

        <?= $this->render('/address/_fields', [
            'model' => $address,
            'form' => $form,
        ]) ?>

        <script>
            $(function() {
                $('#address-method').closest('.form-group').hide();
                // synchronize Address model method with Outgoing method to launch proper validation for Address
                var syncAddressMethod = function() {
                    var oMethod = $('#outgoing-method').val();
                    if (oMethod == 'express' || oMethod == 'priority') {
                        $('#address-method').val('usps');
                    } else if (oMethod == 'ecopost') { 
                        $('#address-method').val('ecopost');
                    } else {
                        $('#address-method').val('qwair');
                    }
                    $('#address-method').change();
                };

                $('#outgoing-method').change(syncAddressMethod);
                syncAddressMethod();
            });
        </script>

        <div class="passport-scans">
            <?php echo \devgroup\dropzone\DropZone::widget([
                'model' => $model,
                'name' => 'file',
                'url' => '/outgoing/upload',
                'storedFiles' => $model->getPassportFilesList(),
                'eventHandlers' => ['addedfile'=>'addHidden'],
                'options' => [
                    'addRemoveLinks'=>true,
                    'dictDefaultMessage'=>Yii::t('app', 'Drop passport scans here to upload'),
                ],
            ]);?>
            <script type="text/javascript">
                var addHidden = function(file) {
                    // create the anchor tag and specify HREF as image name or path
                    var originalLink = document.createElement("a");
                    $(originalLink)
                        .html("original")
                        .attr("class", "fancybox-link")
                        .attr("href", file.original)
                        .attr("rel", "fancybox")
                        .attr("data-fancybox-type", "iframe")
                        .css("text-align", "center")
                    ;
                    $(file.previewElement)
                        .append('<input type="hidden" value="' + file.name + '" name="file[name][]" />')
                        .append('<input type="hidden" value="' + (file.id===undefined ? "" : file.id) + '" name="file[id][]" />')
                        .append(originalLink)
                    ;
                    $(originalLink).fancybox();
                };
            </script>
            <?php echo newerton\fancybox\FancyBox::widget([
                'target' => 'a[rel=fancybox]',
                'helpers' => true,
                'mouse' => true,
                'config' => [
                    'maxWidth' => '90%',
                    'maxHeight' => '90%',
                    'playSpeed' => 7000,
                    'padding' => 0,
                    'fitToView' => false,
                    'width' => '70%',
                    'height' => '70%',
                    'autoSize' => false,
                    'closeClick' => false,
                    'openEffect' => 'elastic',
                    'closeEffect' => 'elastic',
                    'prevEffect' => 'elastic',
                    'nextEffect' => 'elastic',
                    'closeBtn' => false,
                    'openOpacity' => true,
                    'helpers' => [
                        'title' => ['type' => 'float'],
                        'buttons' => [],
                        'thumbs' => ['width' => 68, 'height' => 50],
                        'overlay' => [
                            'css' => [
                                'background' => 'rgba(0, 0, 0, 0.8)'
                            ]
                        ]
                    ],
                ]
            ]);?>
        </div>
    </fieldset>
    <br /><br />
    
    <fieldset>
        <legend>Packing Instructions</legend>
        <?= $form->field($model, 'remove_invoices')->checkbox() ?>

        <?= $form->field($model, 'security_tape')->checkbox() ?>

        <?= $form->field($model, 'insurance')->checkbox() ?>

        <?= $form->field($model, 'user_notes')->textarea(['rows' => 6])->label('Additional comments for packers') ?>

        <?= $form->field($model, 'autoCharge')->checkbox(); ?>
    </fieldset>
    
    <?php if ($model->scenario == Outgoing::SCENARIO_STORE_CREATE): ?>
        <?= $form->field($model, 'user_id')->textInput() ?>
    <?php endif;?>

    <?php if ($model->scenario == Outgoing::SCENARIO_ADMIN_CREATE || $model->scenario == Outgoing::SCENARIO_ADMIN_UPDATE): ?>
        <fieldset>
            <legend>Invoice</legend>
            <?php /* 
                $tpl = ['template' => '
                <div class="col-sm-2">{label}</div>
                <div class="col-sm-10">
                    <div class="input-group col-sm-3 ">
                      {input}
                      <span class="input-group-addon">
                         <?= UnitsHelper::getLabel('currency')?>
                      </span>
                   </div>
                   {error}{hint}
               </div>'];
            ?>
            <?= $form->field($model, 'invoice_shipping', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_packing', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_materials', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_consolidation', $tpl)->textInput() ?>
            
            <?= $form->field($model, 'invoice_spec_requests', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_security_tape', $tpl)->textInput() ?>
            
            <?= $form->field($model, 'invoice_insurance', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_storage', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_other', $tpl)->textInput() ?>
            <?= $form->field($model, 'invoice_total', $tpl)->textInput() */ ?>
            <?= $form->field($model, 'invoice_paid')->checkbox() ?>
        </fieldset>

        <fieldset>
            <legend>Administration</legend>
            <?= $form->field($model, 'user_id')->textInput() ?>

            <?= $form->field($model, 'items_value')->textInput() ?>

            <?= $form->field($model, 'shipping_label_file')->textInput() ?>
            <?php if (!empty($model->shipping_label_file)): ?>
                <?= Html::a('<span class="glyphicon glyphicon-paperclip"></span> Shipping label file download', 
                ['download-label', 'id' => $model->id]) ?> 
                <?php if (file_exists(Yii::getAlias($model->shipping_label_file))): ?>
                    <?= Yii::$app->formatter->asShortSize(
                    filesize(Yii::getAlias($model->shipping_label_file))) ?>
                <?php endif; ?>
            <?php endif; ?>   

            <?//= $form->field($model, 'user_title')->textInput(['maxlength' => 150]) ?>

            <?= $form->field($model, 'tracking')->textInput(['maxlength' => 255]) ?>
             <div class="row">
                <div class="col-sm-3">
                    <?= $form->field($model, 'weight')->textInput(['maxlength' => 5]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3">
                    <?= $form->field($model, 'status')->dropDownList($model->availableStatuses()) ?>
                </div>
            </div>

            <?= $form->field($model, 'operator_notes')->textarea(['rows' => 6]) ?>

        </fieldset>

    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
