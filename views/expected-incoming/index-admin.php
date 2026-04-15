<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Item;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ExpectedIncomingSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Expected Incomings');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expected-incoming-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Expected Incoming',
]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'tracking',
            'store.name',
            'user_id',
            'shop',
            [
                'format' => 'raw',
                'value' => function($data) {
                    if (empty($data->received) || empty($data->incoming)) {
                        return 'not received';
                    } else {
                        return Html::a('Incoming #' . $data->incoming->id, ['incoming/view', 'id' => $data->incoming->id]);
                    }
                    
                }
            ],
            'store_id',
            [
                 'class' => 'yii\grid\ActionColumn',
                 'header' => 'Special Requests',
                 'template' => '{list} {create} {statuses}',
                 'buttons' => [
                     'list' => function($url, $model, $key) {
                        list($type, $relatedId) = $model->resolveSpecRequestTypeAndRelatedId();
                        return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['/spec-request/index', 'type' => $type, 'relatedId' => $relatedId], [
                            'title' => Yii::t('yii', 'Special Requests'),
                        ]);
                     },
                     'create' => function($url, $model, $key) {
                         list($type, $relatedId) = $model->resolveSpecRequestTypeAndRelatedId();
                         return Html::a('<span class="glyphicon glyphicon-plus"></span>', ['/spec-request/create', 'type' => $type, 'relatedId' => $relatedId], [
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
