<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ExpectedIncoming */

$this->title = Yii::t('app', 'Update {modelClass}: ', [
    'modelClass' => 'Expected Incoming',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Expected Incomings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="expected-incoming-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
