<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use app\models\Outgoing;
use app\models\Incoming;
use app\models\Item;
use app\models\User;

$curr = \app\helpers\UnitsHelper::getLabel('currency');

$admin = Yii::$app->user->can(Outgoing::PERM_UPDATE_ALL);
$storeOp = (Yii::$app->user->can(User::ROLE_STORE_OWNER) || Yii::$app->user->can(User::ROLE_STORE_OPERATOR));

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */

$this->title = $model->id;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Outgoings'),
    'url' => ['index']
];
$this->params['breadcrumbs'][] = [
    'label' => $model->id,
    'url' => ['view', 'id' => $model->id]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Invoice');
?>
<div class="outgoing-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if ($admin || $storeOp) : ?>
        <?php if (!empty($model->customerInvoice)): ?>
            <p style="color:green">Store earned: <b><?= $curr?><?= $model->customerInvoice->total - $model->storeInvoice->total ?></b></p>
            <?php if ($admin): ?>
                <p style="color:green">FF earned on shipping: <b><?= $curr?><?= $model->storeInvoice->shipping - $model->shipping_internal_cost ?> </b>
                    (<?=  $model->storeInvoice->shipping ?> - <?= $model->shipping_internal_cost ?>)</p>
            <?php endif; ?>
            <fieldset class="customer-invoice-grid">
                <legend>Invoice for customer (<?= $curr?><?= $model->customerInvoice->total ?>)
                <?php if ($admin): ?>
                    <?= Html::a('Edit', ['/invoice/update', 'id' => $model->customerInvoice->id]) ?>
                <?php endif; ?>
                </legend>
                <?= DetailView::widget([
                    'model' => $model->customerInvoice,
                    'attributes' => [
                        'weight:weight',
                        'shipping',
                        'packing',
                        'materials',
                        'consolidation',
                        'specRequests',
                        'securityTape',
                        'insurance',
                        'storage',  
                        'other',
                        'total',
                    ]
                ]); ?>
            </fieldset>
        <?php endif ?>
        <?php if (!empty($model->storeInvoice)): ?>
            <fieldset class="store-invoice-grid">
                <legend>Invoice for store (<?= $curr?><?= $model->storeInvoice->total ?>) <?php if ($admin): ?><?= Html::a('Edit', ['/invoice/update', 'id' => $model->storeInvoice->id]) ?>
                <?php endif; ?></legend>
                <?= DetailView::widget([
                    'model' => $model->storeInvoice,
                    'attributes' => [
                        'weight:weight',
                        'shipping',
                        'packing',
                        'materials',
                        'consolidation',
                        'specRequests',
                        'securityTape',
                        'insurance',
                        'storage',  
                        'other',
                        'total',
                    ]
                ]); ?>
            </fieldset>
        <?php endif ?>
    <?php endif ?>
</div>
