<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\InventorySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Inventory Management');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="inventory-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Inventory',
]), ['create'], ['class' => 'btn btn-success']) ?>
&nbsp;
<?= Html::a(Yii::t('app', 'View inventory stock changes'), ['/inventory-change/index']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'sku',
            'title',
            'id',
            'quantity',
            'cost',
            //'user_id',
            // 'hub_id',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
