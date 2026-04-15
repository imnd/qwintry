<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\OutgoingSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Outgoing orders');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="outgoing-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a(Yii::t('app', 'Create {modelClass}', [
            'modelClass' => 'Outgoing',
        ]), ['/outgoing/create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'id',
                'format' => 'raw', 
                'value' => function($data) {
                    return Html::a('Order #' . $data->id, ['/outgoing/view', 'id' => $data->id] );
                }
            ],
            [
                'attribute' => 'user_id',
                'format' => 'raw', 
                'value' => function($data) {
                    return 'by ' . $data->user->email . ' #' . $data->user->id;
                }
            ],
            [
                'format' => 'html',
                'value' => function($data) {
                    return $data->addr_line1 . ' ' . $data->addr_line2 . ' <br />' . $data->addr_city . ', ' . $data->addr_zip . ', ' . $data->addr_country;
                }
            ],
        ],
    ]); ?>

</div>
