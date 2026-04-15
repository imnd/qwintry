<?php

use tests\codeception\_pages\LoginPage;
use tests\codeception\StoreHelper;
use tests\codeception\unit\models\LoginFormTest;

$I = new AcceptanceTester($scenario);
$I->wantTo('ensure that login works');

LoginPage::switchSubdomain('catalog');
$loginPage = LoginPage::openBy($I);

$I->see('Login', 'h1');

$I->amGoingTo('try to login with empty credentials');
$loginPage->login('', '');
$I->expectTo('see validations errors');
$I->see('Email cannot be blank.');
$I->see('Password cannot be blank.');

$I->amGoingTo('try to login with wrong credentials');
$loginPage->login('admin', 'wrong');
if (method_exists($I, 'wait')) {
    $I->wait(3); // only for selenium
}
$I->expectTo('see validations errors');
$I->see('Incorrect email or password.');

$I->amGoingTo('try to login with correct credentials');
$loginPage->login('demo@qwintry.com', 'demo');
if (method_exists($I, 'wait')) {
    $I->wait(3); // only for selenium
}
$I->expectTo('see user info');
$I->see('Logout (demo)');
