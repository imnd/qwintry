<?php
function dpm($var)
{
    Yii::$app->session->addFlash('success', '<pre>' . \yii\helpers\VarDumper::dumpAsString($var) . '</pre>');
}

function e($var)
{
    return \yii\helpers\Html::encode($var);
}