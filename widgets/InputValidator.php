<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace app\widgets;

use yii\helpers\Html;
use app\assets\InputValidatorAsset;


class InputValidator extends \yii\base\Widget
{
    public $model;
    public $attribute = '';
    public $expectedInput = '';

    public function init()
    {
        parent::init();
        $view = $this->getView();
        InputValidatorAsset::register($view);

        $fieldNameScanInput = $this->model->formName() . '[' . $this->attribute . ']';

        echo '<div class="form-group">';
        echo '<label class="control-label" style="font-weight:normal">' . $this->model->getAttributeLabel($this->attribute)
            . ' <b>' . $this->expectedInput . '</b></label>';
        echo '<br>';
        echo Html::textInput($fieldNameScanInput, $this->model->{$this->attribute}, ['class' => 'form-control expected-input-validator clear_input',
            'data-expected-input' => $this->expectedInput]);
        echo '</div>';
        //$js = "console.log(jQuery(document))";
        //$js .= "\njQuery(document).on('submit', $formSelector, function (event) {jQuery.pjax.submit(event, '#$id', $options);});";
        //$view->registerJs($js);
    }
}
