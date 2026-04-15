<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Item;
use app\models\Declaration;

/* @var $this yii\web\View */
/* @var $searchModel app\models\IncomingSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Incoming packages');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="incoming-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_search-store', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function($model) {
                    $status = e($model->status);
                    $itemsCount = Declaration::getItemsCountByOwner($model, Declaration::OWNER_TYPE_INCOMING);
                    $itemsSum = Declaration::getItemsSumByOwner($model, Declaration::OWNER_TYPE_INCOMING);
                    return $status . '<br />'. Html::a('<span class="text-' . ($itemsCount ? 'success' : 'danger') . '"> Declaration: ' . "$itemsCount lines (" . \app\helpers\UnitsHelper::getLabel('currency') . "$itemsSum)</span>", [
                        'item/update',
                        'parentType' => 'incoming',
                        'parentId' => $model->id
                    ]); 
                }],
            [
                'value' => 'user.username',
                'label' => 'Username',
            ],
            'weight:weight',
            'tracking',
            'shop',
            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Special Requests',
                'template' => '{list} {create} {statuses}',
                'buttons' => [
                    'list' => function($url, $model, $key) {
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', [
                            '/spec-request/index',
                            'type' => Declaration::OWNER_TYPE_INCOMING,
                            'relatedId' => $model->id
                        ], [
                            'title' => Yii::t('yii', 'Special Requests'),
                        ]);
                    },
                    'create' => function($url, $model, $key) {
                        return Html::a('<span class="glyphicon glyphicon-plus"></span>', [
                            '/spec-request/create',
                            'type' => Declaration::OWNER_TYPE_INCOMING,
                            'relatedId' => $model->id
                        ], [
                            'title' => Yii::t('yii', 'Create new Special Request'),
                        ]);
                    },
                    'statuses' => function ($url, $model, $key) {
                        $requests = $model->getSpecRequests()->all();
                        $html = '<div>';
                        if (!empty($requests)) {
                            foreach ($requests as $request) {
                                $html .= '<div>' .
                                    Html::a('#' . $request->id . ' (' . $request->status . ')', ['/spec-request/view', 'id' => $request->id]) . '</div>';
                            }
                        }
                        return $html;
                    },
                ],
            ],
            ['class' => 'yii\grid\ActionColumn']
        ],
    ]); ?>

</div>
