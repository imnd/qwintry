<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\User;

/* @var $this yii\web\View */
/* @var $model app\models\User */

$this->title = $model->username;
$isAdmin = Yii::$app->user->can(User::PERM_ADMINISTER);

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => [$isAdmin ? 'index-admin' : 'index-store']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= e($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    
    

    <div class="row">
    <div class="col-md-6">


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'store.name',
            'id',
            'external_id',
            'first_name',
            'last_name',
            'email:email',
            'role',
            'status',
            'created_at:datetime',
            'updated_at:datetime',
            ['label' => Yii::t('app', 'Api key'), 'format' => 'raw', 'value' => $model->api_key . ' ' . Html::a(Yii::t('app', 'Api docs'), ['site/api-docs'])]
        ],
    ]) ?>

    </div>
    <div class="col-md-4">
        <div style="padding:15px" class="bg-warning">
        <h3>US shipping address</h3>
        <?= Yii::$app->formatter->asWarehouseAddress($model) ?>
        <?php 
        $this->registerJs('$("document").ready(function(){ 
                $(".us-address").popover({html: true});
            });', \yii\web\View::POS_END); 
        ?>
        </div>
    </div>
    </div>

</div>
