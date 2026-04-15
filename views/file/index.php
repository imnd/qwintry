<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\helpers\NameHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\FileSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Files';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="file-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create File', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'relatedId', 
                'format' => 'html', 
                'value' => function($data) {
                    $relatedClassName = $data->getRelatedClassName();
                    return Html::a($relatedClassName . ' (#' . $data->relatedId . ')', [NameHelper::fromCamelCase($relatedClassName) . '/view', 'id' => $data->relatedId]);
                } 
            ],
            'filepath',
            'extension',
            'role',
            // 'note',
            'storage',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
