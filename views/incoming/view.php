<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\Item;
use app\models\Incoming;
use app\models\File;

/* @var $this yii\web\View */
/* @var $model app\models\Incoming */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Incomings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="incoming-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Customs items', 
          ['/item/view', 'parentType' => \app\models\Declaration::OWNER_TYPE_INCOMING, 'parentId' => $model->id], ['class' => 'btn btn-primary']) ?>

        <?php if ($model->status == Incoming::STATUS_STOCK): ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
        <?php endif; ?>

    </p>

    <?php if (!empty($model->expectedIncoming)): ?>
        Created from expected incoming #<?= e($model->expected_incoming_id) ?>
        <i><?= e($model->expectedIncoming->user_notes) ?></i>
    <?php endif; ?>

<?php if (!empty($model->packagePhotos)) : ?>
Package photos: <br />
<div class="items">
<?php foreach ($model->packagePhotos as $i => $file) : ?>
    <div class="col-md-6 item">
        <div class="thumbnail">
            <div class="img-container">
                

                <?= Html::a(Html::img($file->getImgPreset(File::ROLE_PACKAGE_PHOTO, File::PRESET_THUMB)->getUrl()), $file->getUrl()) ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<br />
<?php endif; ?>


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'part_number',
            'location',
            'status',
            'weight',
            'tracking',
            'shop',
            'user_id',
            'outgoing_id',
            'create_time:datetime',
            'update_time:datetime',
            'op_notes',
            'store_id',
        ],
    ]) ?>

</div>
