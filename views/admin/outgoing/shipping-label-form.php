<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Outgoing;
use app\widgets\InputValidator;
?>

<?php $f = ActiveForm::begin() ?>
<?= $f->errorSummary($form); ?>
<?= InputValidator::widget(['model' => $form, 'attribute' => 'id', 'expectedInput' => $outgoing->id]) ?>
    
<input type="submit" value="Print label" class="btn btn-primary" />

<?php ActiveForm::end(); ?>