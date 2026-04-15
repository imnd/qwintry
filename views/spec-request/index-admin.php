<?php

use yii\helpers\Html;
use yii\grid\GridView;
use Symfony\Component\BrowserKit\Tests\SpecialResponse;
use app\models\SpecRequest;

/* @var $this yii\web\View */
/* @var $searchModel app\models\SpecRequestSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Spec Requests';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="spec-request-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_search', [
        'model' => $searchModel,
        'relatedTypes' => $relatedTypes,
        'types' => $types,
        'statuses' => $statuses,
        'stores' => $stores,
    ]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'store.name',
            'type',
            'status',
            [
                'format' => 'raw',
                'value' => function($data) {
                    return $data->relatedType . ' ' . $data->relatedId . (isset($data->relatedObject->id) ? ' by ' . $data->relatedObject->user->username : '-');
                }
            ],
            'charge',
            'operatorId',

            [
                'class' => 'yii\grid\ActionColumn',
                'buttons' => [
                    'update' => function ($url, $model, $key) {
                        if (Yii::$app->user->can(SpecRequest::PERM_UPDATE, ['id' => $model->id])) {
                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, [
                                'title' => Yii::t('yii', 'Update'),
                            ]);
                        }
                    },
                    'delete' => function ($url, $model, $key) {
                        if (Yii::$app->user->can(SpecRequest::PERM_DELETE, ['id' => $model->id])) {
                            return Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
                                'title' => Yii::t('yii', 'Delete'),
                                'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                'data-method' => 'post',
                                'data-pjax' => '0',
                            ]);
                        }
                    }
                ]
            ],
        ],
    ]); ?>

</div>
