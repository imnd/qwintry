<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Declaration;

/* @var $this yii\web\View */
/* @var $searchModel app\models\IncomingSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Incoming packages');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="incoming-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_search-admin', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('app', 'Create {modelClass}', [
            'modelClass' => 'Incoming',
        ]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'status',
            'store.name',
            'user.username',
            'weight',
            'tracking',
            'shop',
            'location',
            'create_time:datetime',
            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Special Requests',
                'template' => '{list} {create} {statuses}',
                'buttons' => [
                    'list' => function($url, $model, $key) {
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['/spec-request/index', 'type' => Declaration::OWNER_TYPE_INCOMING, 'relatedId' => $model->id], [
                            'title' => Yii::t('yii', 'Special Requests'),
                        ]);
                    },
                    'create' => function($url, $model, $key) {
                        return Html::a('<span class="glyphicon glyphicon-plus"></span>', ['/spec-request/create', 'type' => Declaration::OWNER_TYPE_INCOMING, 'relatedId' => $model->id], [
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
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
