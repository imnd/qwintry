<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\models\Transaction */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Transactions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="transaction-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php
    $attributes = [
        'id',
        'user_id',
        'store_id',
        'amount',
        'result',
        'outgoing_id',
        'note',
        'ip',
        'create_time',
    ];
    if (Yii::$app->user->can(User::ROLE_STORE_OPERATOR) || Yii::$app->user->can(User::ROLE_WH_OPERATOR)) {
        $model->info = var_export($model->info, true);
        $attributes[] = 'info';
    }
    echo DetailView::widget([
        'model' => $model,
        'attributes' => $attributes,
    ]);
    ?>

</div>
