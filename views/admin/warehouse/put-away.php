<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Shipment;
use app\assets\WarehouseAsset;
$this->title = 'Put away';
/**
 * @var yii\web\View $this
 * @var app\models\admin\PutAwayForm $model
 * @var yii\widgets\ActiveForm $form
 */

WarehouseAsset::register($this);

?>

<?php $form = ActiveForm::begin(['enableClientValidation' => false, 'options' => ['class' => 'warehouse-putaway']]) ?>
<div class="row">
<div class="col-sm-4">
<?= $form->field($model, 'relocate')->checkbox() ?>
<?= $form->field($model, 'location') ?>
<?= $form->field($model, 'partNumber') ?>
<?= $form->field($model, 'partNumbers')->textarea(['rows' => 5, 'class' => 'clearable']) ?>

<input type="submit" value="Save" class="btn btn-primary" />
</div>
</div>

<div style="padding-top:40px">
<?= $form->field($model, 'bulk')->checkbox() ?>
</div>
<?php ActiveForm::end(); ?>