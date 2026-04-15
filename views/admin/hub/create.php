<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\Hub */

$this->title = Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Hub',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Hubs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hub-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
