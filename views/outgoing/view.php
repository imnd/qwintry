<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use app\models\Logistics;
use app\models\Outgoing;
use app\models\Incoming;
use app\models\Item;
use app\models\User;

$curr = \app\helpers\UnitsHelper::getLabel('currency');

$admin = Yii::$app->user->can(Outgoing::PERM_UPDATE_ALL);
$storeOp = (Yii::$app->user->can(User::ROLE_STORE_OWNER) || Yii::$app->user->can(User::ROLE_STORE_OPERATOR));

$store = $model->store;

if ($admin) {
    $indexPage = 'index-admin';
} else if (Yii::$app->user->can(User::ROLE_STORE_OPERATOR)) {
    $indexPage = 'index-store';
} else {
    $indexPage = 'index';
}

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */

$this->title = 'Outgoing #' . $model->id;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Outgoings'),
    'url' => [ $indexPage ]
];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="outgoing-view">
    <h1><?= Html::encode($this->title) ?> <span style="font-weight:normal;font-size:smaller; color:#CCC"><?= $model->status ?></span></h1>
    <p>
        <?php
        echo Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']);
        echo Html::a(Yii::t('app', 'View invoice'), ['invoice-view', 'id' => $model->id], ['class' => 'btn btn-primary']);
        echo Html::a('Customs items', 
          ['/item/view', 'parentType' => \app\models\Declaration::OWNER_TYPE_OUTGOING, 'parentId' => $model->id], ['class' => 'btn btn-primary']);

        if ($admin) {
            echo Html::a('Build invoice', ['/admin/outgoing/invoice', 'id' => $model->id], ['class' => 'btn']);
            echo Html::a('Packing list', ['/admin/outgoing/packing-list', 'id' => $model->id], ['class' => 'btn']);
            echo Html::a('Shipping sticker', ['/admin/outgoing/shipping-sticker', 'id' => $model->id], ['class' => 'btn']);
            
            if ($model->invoice_paid) {
                echo Html::a('Shipping label', ['/admin/outgoing/shipping-label', 'id' => $model->id], ['class' => 'btn']);
            }

            if ($model->method == Logistics::METHOD_ECOPOST && !empty($model->tracking)) {
                echo Html::a('CN23+CP71 labels', ['/admin/outgoing/ecopost-cn23', 'id' => $model->id]);
            }
        }
        if ($model->status == Outgoing::STATUS_CREATED) {
            echo Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                    'method' => 'post',
                ],
            ]);
        }
        if ($model->status == Outgoing::STATUS_INVOICE_CREATED && !$model->autoCharge) {
            $invoiceAmount = $model->storeInvoice->total;

            echo Html::a(Yii::t('app', "Pay the invoice: $curr{amount}", ['amount' => $invoiceAmount]), ['pay', 'id' => $model->id], [
                'class' => 'btn btn-success',
                'data' => ['method' => 'post']
            ]);
        }
        ?>
    </p>
    <?php /*
    <fieldset>
        <legend>Inventory in order</legend>
        <?php $qty = $model->getInventoryQty()->all(); ?>
        <div class="row">
        <div class="col-md-5">
            <table class="table table-bordered">
            <tr>
                <th>Item</th>
                <th>Qty</th>
            </tr>
            <?php foreach ($qty as $qtyItem): ?>
                <tr>
                <td><?=Html::encode($qtyItem->inventoryItem->sku) ?> - <?=Html::encode($qtyItem->inventoryItem->title) ?> </td>
                <td> <?=Html::encode($qtyItem->quantity) ?>pcs</td>
                </tr>
            <?php endforeach; ?>
            </table>
        </div>
        </div>
    </fieldset>
    */?>
    <fieldset>
        <legend>Incoming packages in order</legend>
        <?php $incoming = Incoming::findAll(['outgoing_id' => $model->id]) ?>
        <ul>
        <?php foreach ($incoming as $inc): ?>
            <li><?= $inc->id ?> / <?= $inc->tracking ?> / <?= $inc->shop ?> / <?= $inc->weight ?>
        <?php endforeach; ?>
        </ul>
    </fieldset>
    <?php
    if (!empty($model->shipping_label_file)) {
        echo Html::a('<span class="glyphicon glyphicon-paperclip"></span> Shipping label file download', 
        ['download-label', 'id' => $model->id]);
        if (file_exists(Yii::getAlias($model->shipping_label_file))) {
            echo Yii::$app->formatter->asShortSize(filesize(Yii::getAlias($model->shipping_label_file)));
        }
    }
    ?>

    <?php /* if (!empty($model->invoice_total)): ?>
    <fieldset>
    <legend>Invoice (<?= $curr?><?=$model->invoice_total?>)</legend>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'invoice_shipping',
            'invoice_packing',
            'invoice_materials',
            
            'invoice_consolidation',
            'invoice_spec_requests',
            'invoice_security_tape',
                    
            'invoice_insurance',
            'invoice_storage',  
            'invoice_other',
            
            'invoice_total',
            'invoice_paid:boolean',
        ]
        ]); ?>

    </fieldset>
    <?php endif;  */ ?>

    <br /><br />

    <fieldset>
        <legend><?= Yii::t('app', 'Recipient address') ?></legend>
        <?= Yii::$app->formatter->asAddress($model->address) ?>
    </fieldset>

    <br /><br />

    <fieldset>
        <legend><?= Yii::t('app', 'Passport details') ?></legend>
        <?= DetailView::widget([
            'model' => $model->address,
            'attributes' => [
                'passportNumber',
                'passportIssueDate',
                'passportIssuerInfo',
                'passportCountry',
                'passportAddress',
            ],
        ])?>
        <p><b>Passport scans</b></p>
        <?php
        $passportFiles = $model->getPassportFilesList();
        foreach ($passportFiles as $file) {
            echo Html::a($file['name'], [$file['original']], [
                'class' => 'fancybox-link',
                'rel' => 'fancybox',
            ]);
        }
        echo newerton\fancybox\FancyBox::widget([
            'target' => 'a[rel=fancybox]',
            'helpers' => true,
            'mouse' => true,
            'config' => [
                'maxWidth' => '90%',
                'maxHeight' => '90%',
                'playSpeed' => 7000,
                'padding' => 0,
                'fitToView' => false,
                'width' => '70%',
                'height' => '70%',
                'autoSize' => false,
                'closeClick' => false,
                'openEffect' => 'elastic',
                'closeEffect' => 'elastic',
                'prevEffect' => 'elastic',
                'nextEffect' => 'elastic',
                'closeBtn' => false,
                'openOpacity' => true,
                'helpers' => [
                    'title' => ['type' => 'float'],
                    'buttons' => [],
                    'thumbs' => ['width' => 68, 'height' => 50],
                    'overlay' => [
                        'css' => [
                            'background' => 'rgba(0, 0, 0, 0.8)'
                        ]
                    ]
                ],
            ]
        ]);
        ?>
    </fieldset>

    <br /><br />

    <fieldset>
        <legend>Order details</legend>
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'method',
                'create_time:datetime',
                'user.username',
                'user_title',
                'tracking',
                'weight:weight',
                'status',
                'address.phone',
                'address.email',
                'remove_invoices:boolean',
                'security_tape:boolean',
                'insurance:boolean',
                'user_notes:ntext',
                'operator_notes:ntext',
                'type',
                'address.firstName',
                'address.lastName',
                'location',
                'invoice_paid:boolean',
                'autoCharge:boolean',
                'deliveryType',
                'deliveryPickup',
            ],
        ]) ?>
    </fieldset>

    <?php /*
    <h1>Inventory changes related to this order</h1>
    <?= GridView::widget([
      'dataProvider' => $model->getInventoryChangesDataProvider(),
      'columns' => [
        'create_time:datetime',
        'inventoryItem.sku',
        'inventoryItem.title',
        'qty_change',
        'qty_after',
        'inventory_id',
        'note',

      ],
    ]) ?>
    */ ?>

    <?php if ($admin): ?>
        <h1>Changes log</h1>
        <table class="table table-striped table-bordered">
        <?php foreach ($model->log as $row): ?>
            <?php $updates = unserialize($row['message']); ?>
            <tr>
                <td>
                    <?php foreach($updates as $attrName => $v): ?>
                        <b><?=$attrName ?></b> <?= $v[0] ?> => <?= $v[1] ?><br />
                    <?php endforeach; ?>
                </td>
                <td><?=$row['prefix']?></td>
                <td><?= date('Y-m-d H:i', $row['log_time']); ?></td>
            </tr>
        <?php endforeach; ?>
        </table>   
    <?php endif; ?>

</div>
