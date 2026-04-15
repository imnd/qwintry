<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Menu;
use yii\bootstrap\Nav;
use yii\widgets\Breadcrumbs;
use app\assets\WarehouseAsset;
use app\widgets\Alert;
use yii\bootstrap\NavBar;

/**
 * @var \yii\web\View $this
 * @var string $content
 */
WarehouseAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?php if (YII_ENV == 'dev'): ?>
        <link rel="shortcut icon" href="/favicon-dev.ico" />
    <?php endif; ?>    
    <meta charset="<?= Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>


    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no"> 
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black" />


  <!-- Standard iPhone --> 
  <link rel="apple-touch-icon-precomposed" sizes="57x57" href="/sites/all/themes/iqwintry2/images/apple-touch-icon-57x57.png" />
  <!-- Retina iPhone --> 
  <link rel="apple-touch-icon-precomposed" sizes="114x114" href="/sites/all/themes/iqwintry2/images/apple-touch-icon-114x114.png" />
  <!-- Standard iPad --> 
  <link rel="apple-touch-icon-precomposed" sizes="72x72" href="/sites/all/themes/iqwintry2/images/apple-touch-icon-72x72.png" />
  <!-- Retina iPad --> 
  <link rel="apple-touch-icon-precomposed" sizes="144x144" href="/sites/all/themes/iqwintry2/images/apple-touch-icon-144x144.png" />
  <link rel="apple-touch-startup-image" href="/sites/all/themes/iqwintry2/images/startup.png">



</head>
<body>

<?php $this->beginBody() ?>


     
<!-- top menu -->

    <!-- 1 -->
    <?php NavBar::begin(['brandLabel' => 'FF / ' . $this->title, 'brandUrl' => '/admin/warehouse']) ?>

        <?php if (Yii::$app->user->can(\app\models\Outgoing::PERM_ADMINISTER)):?>

            <?php
               

                $menuItems = [
                    ['label' => 'Receive', 'url' => ['/admin/warehouse/receive']],
                    ['label' => 'Put away', 'url' => ['/admin/warehouse/putaway']],
                    ['label' => 'Validate location', 'url' => ['/admin/warehouse/validate-location']],
                    ['label' => 'Website', 'url' => ['/']],
                ];
            ?>
            <?=Html::csrfMetaTags();?>

        <?php else: ?>


            <?php 
                $menuItems = [
                    ['label' => 'Signup', 'url' => ['/site/signup']],
                    ['label' => 'Login', 'url' => ['/site/login']],
                ];
            ?>

    <?php endif; ?>

                


    <?php

      echo Nav::widget([
            'options' => ['class' => 'navbar-nav navbar-right'],
            'items' => $menuItems
        ]);

    ?>

    <?php NavBar::end(); ?>
    <!-- 2 -->

<!-- /top menu -->

    



        
            

            <?= Alert::widget() ?>
            <?php if (Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index'): ?>                
                <?= $content ?>
            <?php else: ?>    
                <!-- inner-content --><div class="inner-content"> <div class="container clearfix">

				

                <?= Breadcrumbs::widget([
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ]) ?>
					

                <?= $content ?>
                <!-- /inner-content --></div></div>
            <?php endif; ?>




<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
