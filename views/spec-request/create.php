<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\SpecRequest */

$this->title = 'Create Spec Request';
$this->params['breadcrumbs'][] = ['label' => 'Spec Requests', 'url' => ['index', 'type' => $type, 'relatedId' => $relatedId]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="spec-request-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
