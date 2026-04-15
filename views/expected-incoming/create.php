<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\ExpectedIncoming */

$this->title = Yii::t('app', 'Create {modelClass}', [
    'modelClass' => 'Expected Incoming',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Expected Incomings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expected-incoming-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
