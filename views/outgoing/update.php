<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */

$this->title = Yii::t('app', 'Update {modelClass}: ', [
    'modelClass' => 'Outgoing',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Outgoings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="outgoing-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact('model', 'incomings', 'address')) ?>

</div>
