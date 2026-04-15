<?php

namespace tests\codeception\unit;

use Yii;
use yii\codeception\DbTestCase;
use tests\codeception\StoreHelper;

class DbTestCaseWithStore extends DbTestCase
{
    /**
     * (non-PHPdoc)
     * @see \yii\codeception\TestCase::setUp()
     */
    protected function setUp()
    {
        StoreHelper::switchRootDomain();
        parent::setUp();
    }
    
    /**
     * Switches server name to chosen subdomain instead of root domain
     * 
     * @param string $subdomain subdomain part of the server name that should be active
     * 
     * @return void
     */
    protected function switchSubdomain($subdomain)
    {
        StoreHelper::switchSubdomain($subdomain);
        \Yii::$app->currentStore->init();
    }
    
    /**
     * Reverts current domain into initial state
     * 
     * @return void
     */
    protected function switchRootDomain()
    {
        StoreHelper::switchRootDomain();
        \Yii::$app->currentStore->init();
    }
}