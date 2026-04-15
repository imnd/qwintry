<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ListView;

/* @var $this yii\web\View */
/* @var $model app\models\SpecRequest */
/* @var $customerFiles \yii\data\ActiveDataProvider */
/* @var $operatorFiles \yii\data\ActiveDataProvider */

$this->title = 'Spec Request #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Spec Requests', 'url' => ['index', 'type' => $model->relatedType, 'relatedId' => $model->relatedId]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="spec-request-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'customerNotes:ntext',
            'relatedType',
            'relatedId',
            'type',
            'status',
            'notes:ntext',
            'handling',
            'charge',
            'operatorId',
        ],
    ]) ?>
    
    <?php if ($customerFiles->getCount() > 0) :?>
    <?= 'Customer attachments' ?>:
    <?= ListView::widget([
        'dataProvider' => $customerFiles,
        'itemView' => '_attachment',
        'layout' => '{items}'
    ]); ?>
    <br />
    <?php endif; ?>

    <?php if ($operatorFiles->getCount() > 0) :?>
    <?= 'Operator attachments' ?>:
    <?= ListView::widget([
        'dataProvider' => $operatorFiles,
        'itemView' => '_attachment',
        'layout' => '{items}'
    ]); ?>
    <br />
    <?php endif; ?>

</div>
