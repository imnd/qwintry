<?php

use tests\codeception\_pages\Page;

$I = new FunctionalTester($scenario);
$I->wantTo('ensure that home page works');
Page::switchSubdomain('catalog');

$I->amOnPage(Yii::$app->homeUrl);
$I->see('Fulfillment done right');
$I->seeLink('About');
$I->click('About');
$I->see('This is the About page.');

Page::switchRootDomain();
