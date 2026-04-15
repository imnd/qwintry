<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\admin\PickJob */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pick Jobs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$pickItems = $model->pickItems;

?>
<div class="pick-job-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <h3>Pick items in this job:</h3>
    <ul>
    <?php foreach ($pickItems as $item): ?>
        <li><?= $item->id ?> / <?= Html::a($item->relatedType . ' ' . $item->relatedId, 
        ['/incoming/view', 'id' => $item->relatedId]) ?> / picked? <?= $item->picked ?> / cell: <?= $item->cell ?>
    <?php endforeach; ?>
    </li>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'pickerId',
            'type',
            'createTime',
            'completed',
        ],
    ]) ?>

</div>
