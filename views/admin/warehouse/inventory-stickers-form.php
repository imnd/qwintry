<?php

use yii\helpers\Html;
?>

<?= Html::beginForm('inventory-stickers') ?>

<div class="row">
<div class="col-md-2">
<label>Number of stickers</label>
<div class="form-group"><?= Html::textInput('num', 20, ['class' => 'form-control']) ?></div>
</div>
</div>

<div class="row">
<div class="col-md-2">
<label>Start from</label>
<div class="form-group"><?= Html::textInput('start_from', sprintf('%08d', 
	file_get_contents(Yii::getAlias('@runtime') . '/inventory-sticker-counter')), ['class' => 'form-control']) ?></div>
</div>
</div>

<?= Html::submitInput('Print', ['class' => 'btn btn-primary']) ?>

<?= Html::endForm() ?>