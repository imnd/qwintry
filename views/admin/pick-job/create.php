<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\admin\PickJob */

$this->title = Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Pick Job',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Pick Jobs'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pick-job-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
