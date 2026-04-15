<?php
use \yii\helpers\Url;

/* @var $this yii\web\View */
$this->title = 'Qwintry Fulfillment';
?>
<div class="site-index">

    <div class="jumbotron">
        <h1>Fulfillment in the cloud.</h1>

        <p class="lead">Qwintry cloud-based software for stores and mailforwarders is ready to rock!</p>

        <?php if (Yii::$app->user->isGuest): ?>
            <p><a class="btn btn-lg btn-success" href="<?=Url::to('/site/signup') ?>">Sign Up</a></p>
        <?php else: ?>
            <p>
            <a class="btn btn-lg btn-success" href="<?=Url::to('/expected-incoming/index-store') ?>">Expected</a> 
            <a class="btn btn-lg btn-success" href="<?=Url::to('/incoming/index-store') ?>">Incoming</a>     
            <a class="btn btn-lg btn-success" href="<?=Url::to('/outgoing/index-store') ?>">Outgoing</a>

            </p>
        <?php endif; ?>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4">
                <h2>Inventory tracking</h2>

                <p>While Qwintry Fulfillment primary usage is package forwarding (suitable for mail forwarders and small online stores), the traditional fulfillment with inventory, which fits better for bigger stores with real stock, 
                is also available upon request — just drop us a message.</p>

                <p><a class="btn btn-default" href="<?= Url::to('api-docs') ?>">Documentation &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Logistics attached</h2>

                <p>We are strategic partners of <a href="http://www.endicia.com/" target="blank">Endicia</a> and we provide USPS Priority Express International &amp; Priority International delivery methods,
                as well as our own delivery method <a href="http://logistics.qwintry.com/" target="blank">Qwintry Air</a>. That gives our customers an opportunity 
                to do worldwide delivery via USPS and also do speedy and affordable delivery to former 
                CIS countries (Russia, Belarus, Kazakhstan) via Qwintry Air.</p>

                <p><a class="btn btn-default" href="http://logistics.qwintry.com/">Qwintry Air website</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Simple API integration</h2>

                <p>The API is in alpha-testing now and is planned to be released on February, 2014. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
                    dolore magna aliqua. Ut enim ad minim veniam, quis nostrud. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
                    fugiat nulla pariatur.</p>

                <p><a class="btn btn-default" href="<?= Url::to('api-docs') ?>">API documentation &raquo;</a></p>
            </div>
        </div>

    </div>
</div>
