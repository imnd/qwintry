<?php

namespace app\components;

use Yii;
use yii\helpers\Json;
use yii\helpers\Html;

class SmartDeleteColumn extends \yii\grid\ActionColumn
{
    public $template = '{view} {update} {markdeleted}';
    /**
     * @var string the label for the markAsDeleted button. Defaults to "View".
     * Note that the label will not be HTML-encoded when rendering.
     */
    public $buttonLabel;
    /**
     * @var array the HTML options for the markAsDeleted button tag.
     */
    public $buttonOptions = [];
    /**
     * @var string the confirmation message to be displayed when markAsDeleted button is clicked.
     * By setting this property to be false, no confirmation message will be displayed.
     * This property is used only if <code>$this->buttons['markAsDeleted']['click']</code> is not set.
     */
    public $confirmation = 'Delete?';
    /**
     * @var string a javascript function that will be invoked after the markAsDeleted ajax call.
     * This property is used only if <code>$this->buttons['markAsDeleted']['click']</code> is not set.
     *
     * The function signature is <code>function(link, success, data)</code>
     * <ul>
     * <li><code>link</code> references the markAsDeleted link.</li>
     * <li><code>success</code> status of the ajax call, true if the ajax call was successful, false if the ajax call failed.
     * <li><code>data</code> the data returned by the server in case of a successful call or XHR object in case of error.
     * </ul>
     * Note that if success is true it does not mean that the markAsDeleted was successful, it only means that the ajax call was successful.
     *
     * Example:
     * <pre>
     *  array(
     *     class'=>'\yii\grid\ActionColumn',
     *     'afterDelete'=>'function(link,success,data){ if(success) alert("Delete completed successfuly"); }',
     *  ),
     * </pre>
     */
    public $afterDelete = 'function(){}';

    /**
     * Initializes the default buttons (view, update, markAsDeleted).
     */
    protected function initDefaultButtons()
    {
        parent::initDefaultButtons();
  
        if ($this->buttonLabel===null)
            $this->buttonLabel = Yii::t('app', 'Mark as deleted');

        $confirmation = (is_string($this->confirmation)) ? "if (!confirm(" . Json::encode($this->confirmation) . ")) {return false;}" : '';

        $csrf = (Yii::$app->request->enableCsrfValidation) ? '"_csrf" : "' . Yii::$app->request->getCsrfToken() .  '",' : '';

        $this->buttons['markdeleted'] = function ($url, $model, $key) {
            $options = array_merge([
                'class'=>'markdeleted-button',
                'title' => Yii::t('yii', $this->buttonLabel),
            ], $this->buttonOptions);
            return Html::a('<span class="glyphicon glyphicon-remove-circle"></span>', $url, $options);
        };
        ?>
        <script type="text/javascript">
        $(function() {
            $('.markdeleted-button').click(function(e) {
                e.preventDefault();
                <?= $confirmation?>

                var th = $(this).parent().parent(),
                    afterDelete = <?= $this->afterDelete?>;

                $.ajax({
                    type : "POST",
                    url  : jQuery(this).attr('href'),
                    data : {
                        <?= $csrf?>
                    },
                    success : function(data) {
                        th.remove();
                        afterDelete(th, true, data);
                    },
                    error : function(XHR) {
                        return afterDelete(th, false, XHR);
                    }
                });
                return false;
            });
        });
        </script>
        <?php
    }
}