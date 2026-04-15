<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\models\Inventory */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Inventories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'sku',
            'title',
            'id',
            'quantity',
            'cost',
            'user_id',
            'hub_id',
        ],
    ]) ?>


    <h1>Inventory changes</h1>
      <?= GridView::widget([
          'dataProvider' => $model->getInventoryChangesDataProvider(),
          'columns' => [
            'create_time:datetime',
            'inventoryItem.sku',
            'inventoryItem.title',
            'outgoing_id',
            'qty_change',
            'qty_after',
            'inventory_id',
            'note',

          ],
        ]) ?>

</div>
