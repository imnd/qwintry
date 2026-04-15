<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Outgoing;
use app\widgets\InputValidator;


use app\assets\WarehouseAsset;
$this->title = 'Assign BP';
/**
 * @var yii\web\View $this
 * @var app\models\admin\PutAwayForm $model
 * @var yii\widgets\ActiveForm $form
 */

WarehouseAsset::register($this);


?>

<?php $form = ActiveForm::begin(['enableClientValidation' => false, 'options' => ['class' => 'warehouse-pick-incoming']]) ?>
<?= $form->errorSummary($outgoing) ?>

<div class="row">
<div class="col-sm-4">

<?= $form->field($outgoing, 'location')->label('BP number for cell #' . $cell) ?>
<?= $form->field($outgoing, 'id')->hiddenInput()->label('') ?>
<?= Html::hiddenInput('cell', $cell) ?>


<input type="submit" value="Save" class="btn btn-primary" />

</div>
</div>

<?php ActiveForm::end(); ?>