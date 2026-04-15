<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */

$this->title = Yii::t('app', 'Invoice for outgoing #{id} ', [
    'id' => $model->id
]);
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Outgoings'),
    'url' => ['index']
];
$this->params['breadcrumbs'][] = [
    'label' => $model->id,
    'url' => ['/outgoing/view', 'id' => $model->id]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Invoice');
?>
<div class="outgoing-invoice">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form-invoice', [
        'model' => $model,
    ]) ?>

</div>
