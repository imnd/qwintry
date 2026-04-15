<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var string $name
 * @var string $message
 * @var Exception $exception
 */

$this->title = '404';
$this->context->layout = '//main';
?>
<div style="text-align: center;">
<h4>
Ошибка 404 - страница не найдена.</h4> 
<h4>
К сожалению, запрошенной страницы не существует. Очень жаль.
</h4> 

<img src="/images/personaj-maintainance.png" alt="">
</div>