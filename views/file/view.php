<?php

use yii\helpers\Html;
use app\helpers\NameHelper;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\File */

$relatedObjectClassName = $model->getRelatedClassName();
$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => $relatedObjectClassName . ' (#' . $model->relatedId . ')', 'url' => [NameHelper::fromCamelCase($relatedObjectClassName) . '/view', 'id' => $model->relatedId]];
$this->params['breadcrumbs'][] = ['label' => 'Files', 'url' => ['index', 'FileSearch' => ['related' => $model->relatedId]]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="file-view">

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

    <h3>Download: <?= Html::a($model->filepath, $model->url) ?></h3>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'relatedId',
            'filepath',
            'extension',
            'role',
            'note',
            'storage',
        ],
    ]) ?>

</div>
