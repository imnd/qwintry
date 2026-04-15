<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use app\models\Outgoing;
use yii\helpers\Url;
?>

<h1>Packing instructions for order <?=$model->id?> <barcode style="margin-top:10px" type="C128B" size="0.8" height="1.2" code="<?= $model->id ?>" /></h1>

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
*/ ?>

<?php
foreach ($model->incoming as $inc) {
    $items[] = Yii::$app->formatter->asIncoming($inc);
}

echo Html::ul($items, ['encode' => false]);
?>

<fieldset>
    <legend>Order details</legend>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'user_id',
            'method',
            'weight',
            'remove_invoices',
            'security_tape',
            'insurance',
            'user_notes:ntext',
            'operator_notes:ntext',
        ],
    ]) ?>
</fieldset>

<?php if (!empty($model->operator_notes)): ?>
    <div style="page-break-after:always"></div>
    <h1>Confidential</h1>
    <?= e(nl2br($model->operator_notes)) ?>
<?php endif; ?>

<div style="visibility:screenonly">
    <h3><a href="<?= Url::to(['/outgoing/view', 'id' => $model->id]) ?>">Go to outgoing</a></h3>
</div>