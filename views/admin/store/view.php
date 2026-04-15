<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Store */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Stores'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="store-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Transactions'), ['/transaction/index-admin', 'ts' => ['store_id' => $model->id]], ['class' => 'btn btn-primary']) ?>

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
            'id',
            'balance',
            'domain',
            'name',
            'template_class',
        ],
    ]) ?>

    <a href="<?= Url::to(['outgoing/index-admin', 'os' => ['store_id' => $model->id]]) ?>">Outgoing:
    <?= $model->getOutgoing()->count() ?>
    </a>

    <a href="<?= Url::to(['incoming/index-admin', 'is' => ['store_id' => $model->id]]) ?>">Incoming:
    <?= $model->getIncoming()->count() ?>
    </a>

    <a href="<?= Url::to(['user/index-admin', 'us' => ['store_id' => $model->id]]) ?>">Customers:
    <?= $model->getUser()->count() ?>
    </a>

    <h3>Store settings</h3>
    <pre>
    <?php print_r(unserialize($model->settings)) ?>
    </pre>
</div>
