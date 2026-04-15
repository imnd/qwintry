<?php

use yii\helpers\Html;
use app\models\Declaration;
use yii\grid\GridView;
use app\helpers\UnitsHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Item */

if ($parentType == Declaration::OWNER_TYPE_INCOMING) {
    $viewLink = ['incoming/view', 'id' => $parent->id];
} else if ($parentType == Declaration::OWNER_TYPE_OUTGOING) {
    $viewLink = ['outgoing/view', 'id' => $parent->id];
} else {
    $viewLink = ['expected-incoming/view', 'id' => $parent->id];
}

$this->title = Yii::t('app', 'Customs information for ') . ' ' .  ucfirst($parentType) . ' #' . $parent->id;

$this->params['breadcrumbs'][] = [
    'label' => ucfirst($parentType) . ' #' . $parent->id,
    'url' => $viewLink
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update customs info');
?>

<div class="item-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= Html::a('Update items', [
        'update',
        'parentType' => $parentType,
        'parentId' => $parent->id
    ], ['class' => 'btn btn-primary'])?>

    <?= GridView::widget([
        'dataProvider' => (new \yii\data\ArrayDataProvider(['allModels' => $items])),
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'descr',
            'descrLocal',
            'quantity',
            [
                'attribute' => 'totalValue',
                'value' => function($row) {
                    return UnitsHelper::getLabel('currency') . $row->totalValue;
                }
            ],
            [
                'attribute' => 'totalWeight',
                'value' => function($row) {
                    return $row->totalWeight . ' ' . UnitsHelper::getLabel('weight');
                }
            ]
        ],
    ]) ?>
</div>
