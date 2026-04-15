<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace app\widgets;

use yii\jui\AutoComplete;
use yii\helpers\Url;
use yii\web\JsExpression;

class UserAutocomplete extends \yii\bootstrap\Widget
{
    public $model;
    public $attribute = 'user_id';
    public $label = 'Username';

    public function init()
    {
        parent::init();

        $fieldIdName = $this->model->formName() . '[' . $this->attribute . ']';
        echo '<div class="form-group">';
        echo '<label>' . $this->label . '</label>';

        echo "<input type='hidden' name='" . $this->model->formName() . "[" . $this->attribute . "]' value=\"" .
            (isset($this->model->user_id) ? $this->model->user_id : '')
            . "\"  />";
        echo AutoComplete::widget([
            'name' => 'tracking_autocomplete',
            'id' => 'tracking_autocomplete',
            'value' => empty($this->model->user_id) ? '' : $this->model->user_id,
            'options' => ['class' => 'form-control'],
            'clientOptions' => [
                'source' => Url::toRoute("/user/autocomplete"),
                'autoFill' => true,
                'minLength' => '3',
                'select' => new JsExpression("function( event, ui ) {
	                $('[name=\"" . $fieldIdName . "\"]').val(ui.item.id);
	          }")
            ],
        ]);
        echo '</div>';
    }
}