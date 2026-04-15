<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Outgoing;

use app\assets\WarehouseAsset;
$this->title = 'Start pick outgoing';
/**
 * @var yii\web\View $this
 * @var app\models\admin\PutAwayForm $model
 * @var yii\widgets\ActiveForm $form
 */

WarehouseAsset::register($this);

$outgoings = Outgoing::find()->where(['status' => Outgoing::STATUS_APPROVED])->with('incoming')->all();
$outgoingOpts = [];

foreach ($outgoings as $outgoing) {
    $outgoingOpts[$outgoing->id] = '#' . $outgoing->id . ' <span style="font-weight:normal">' . 
    Yii::$app->formatter->asRelativeTime($outgoing->create_time) . ' by ' . $outgoing->user->username  .  ' (' . count($outgoing->incoming) . ' packages)</span>';
}

?>

<?php $form = ActiveForm::begin(['enableClientValidation' => false, 'options' => ['class' => 'warehouse-pick']]) ?>
<div class="row">
<div class="col-sm-4">

<?= $form->field($model, 'outgoingSelected')->checkboxList($outgoingOpts, ['encode' => false]) ?>

<input type="submit" value="Start picking" class="btn btn-primary" />
</div>
</div>

<?php ActiveForm::end(); ?>