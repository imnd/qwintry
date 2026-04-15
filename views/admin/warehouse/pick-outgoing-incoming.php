<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Outgoing;
use app\widgets\InputValidator;


use app\assets\WarehouseAsset;
$this->title = 'Pick incoming';
/**
 * @var yii\web\View $this
 * @var app\models\admin\PutAwayForm $model
 * @var yii\widgets\ActiveForm $form
 */

WarehouseAsset::register($this);


?>

<?php $form = ActiveForm::begin(['enableClientValidation' => false, 'options' => ['class' => 'warehouse-pick-incoming']]) ?>
<?= $form->errorSummary($pickItem) ?>

<div class="row">
<div class="col-sm-4">


<?= InputValidator::widget(['model' => $pickItem, 'attribute' => 'enteredLocation', 'expectedInput' => $pickItem->incoming->location]) ?>
<?//= $form->field($pickItem->incoming, 'location') ?>

<?= InputValidator::widget(['model' => $pickItem, 'attribute' => 'enteredPartNumber', 'expectedInput' => $pickItem->incoming->part_number]) ?>

<div class="hidden">
<?= $form->field($pickItem, 'id')->hiddenInput()->label('') ?>
</div>

<?= $form->field($pickItem, 'cell') ?>


<input type="submit" value="Next incoming" class="btn btn-primary" />

</div>
</div>

<?php ActiveForm::end(); ?>