<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Outgoing;

/* @var $this yii\web\View */
/* @var $searchModel app\models\OutgoingSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Outgoing orders');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="outgoing-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_search-admin', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Outgoing',
]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'method',
            'store.name',
            'status',
            [
                'format' => 'raw',
                'value' => function($data) {
                    $items = [];
                    foreach ($data->incoming as $inc) {
                        $items[] = Yii::$app->formatter->asIncoming($inc);
                    }
                    return Html::ul($items, ['encode' => false]);
                }
            ],
            [
                'format' => 'raw',
                'label' => 'Recipient address',
                'value' => function($data) {
                    return 'by ' . $data->user->username . ' for:<br /> ' . ($data->addressId ? Yii::$app->formatter->asAddress($data->address) : '');
                }
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
