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
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Outgoing',
]), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'format' => 'raw',
                'value' => function($data) {
                    return 'ID:' . $data->id . ' ' . $data->method . '<br />' .  
                        (empty($data->customerInvoice->total) ? 'No invoice yet' : 'Invoice: ' . \app\helpers\UnitsHelper::getLabel('currency') . $data->customerInvoice->total) .
                        ($data->invoice_paid ? ' (invoice paid) ' : ' '. Html::a('Pay', ['pay', 'id' => $data->id]))
                        ;
                }
            ],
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
                    return $data->first_name . ' ' . $data->last_name . '<br /> '  . Yii::$app->formatter->asAddress($data);
                }
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => "{view}\n{update}\n{delete}",
            ],
        ],
    ]); ?>

</div>
