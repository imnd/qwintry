<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Outgoing */

$this->title = Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Outgoing',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Outgoings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="outgoing-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', compact('model', 'incomings', 'address')) ?>

</div>
