<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\Item;

/* @var $this yii\web\View */
/* @var $model app\models\ExpectedIncoming */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Expected Incomings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expected-incoming-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Customs items', 
          ['/item/view', 'parentType' => \app\models\Declaration::OWNER_TYPE_EXPECTED_INCOMING, 'parentId' => $model->id], ['class' => 'btn btn-primary']) ?>

        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'received:boolean',
            'id',
            'tracking',
            'user_notes',
            'user.username',
            'shop',
            'create_time',
            'update_time',
            'store_id',
        ],
    ]) ?>

</div>
