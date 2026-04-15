<?php
use \yii\helpers\Url;

/* @var $this yii\web\View */
$this->title = 'Shopogol Delaware';
?>
<div class="site-index">

    <div class="jumbotron">
        <h1>Шопогол теперь и в Делавере!</h1>

        <p class="lead">Your american shopper</p>

        <?php if (Yii::$app->user->isGuest): ?>
            <p><a class="btn btn-lg btn-success" href="<?=Url::to('/site/signup') ?>">Sign Up</a></p>
        <?php else: ?>
            <p><a class="btn btn-lg btn-success" href="<?=Url::to('/outgoing/create') ?>">Create outgoing order</a>
            <a class="btn btn-lg btn-primary" href="<?=Url::to('/inventory/index') ?>">View dashboard</a>

            </p>
        <?php endif; ?>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4">
                <h2>1 доллар за консолидацию</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="#">Documentation &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>0% налог</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="#">Forum &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>5% помощь при покупке</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
                    ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="#">Extensions &raquo;</a></p>
            </div>
        </div>

    </div>
</div>
