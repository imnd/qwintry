<?php
/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class InputValidatorAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    /* public $jsOptions = array(
     'position' => \yii\web\View::POS_HEAD
     );*/

    public $css = [
        //'css/site.css',
        'css/widget-input-validator.css'
    ];
    public $js = [
        'js/widget-input-validator.js',
    ];
    public $depends = [
        //'app\assets\AppAsset',
        'app\assets\WarehouseAsset'
    ];
}
