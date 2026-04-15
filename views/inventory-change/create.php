<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\InventoryChange */

$this->title = Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Inventory Change',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Inventory Changes'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-change-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
