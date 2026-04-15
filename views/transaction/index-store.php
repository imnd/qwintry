<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\TransactionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Transactions');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaction-index">

    <h1><?= Html::encode($this->title) ?>

    <?= Yii::$app->currentStore->balance ?>
    <?= Html::a('<span class="glyphicon glyphicon-plus"></span> ' .Yii::t('app', 'Top up the balance'), '/user/top-up', 
        ['class' => 'btn btn-success btn-sm']) ?></h1>
    <?= $this->render('_search-store', ['model' => $searchModel]); ?>

    <p>This page shows balance transactions for your store. Transaction applied to your store balance.</p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            [
                'format' => 'raw',
                'label' => 'User',
                'attribute' => 'user_id',
                'value' => function($data) {
                    if (!empty($data->user_id)) {
                        return Html::a($data->user->username, ['user/view', 'id' => $data->user_id]);
                    }
                }
            ],            
            'amount',
            [
                'label' => 'Balance after transaction',
                'value' => 'result',
                'attribute' => 'result'
            ],
            [
                'format' => 'raw',
                'label' => 'Related outgoing',
                'value' => function($data) {
                    if (!empty($data->outgoing_id)) {
                        return Html::a('#' . $data->outgoing_id, ['outgoing/view', 'id' => $data->outgoing_id]);
                    }
                }
            ],
            'note',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => "{view}\n{delete}",
            ],
        ],
    ]); ?>

</div>
