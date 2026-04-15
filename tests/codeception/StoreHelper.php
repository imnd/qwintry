<?php

namespace tests\codeception;

use Yii;

class StoreHelper
{
    private static $_baseDomain;
    
    /**
     * Switches server name to chosen subdomain instead of root domain
     * 
     * @param string $subdomain subdomain part of the server name that should be active
     * 
     * @return void
     */
    public static function switchSubdomain($subdomain)
    {
        if (!isset(self::$_baseDomain)) {
            self::$_baseDomain = $_SERVER['SERVER_NAME'];
        }
        $_SERVER['SERVER_NAME'] = $subdomain . '.' . self::$_baseDomain;
        //\Yii::$app->currentStore->init();
    }
    
    /**
     * Reverts current domain into initial state
     * 
     * @return void
     */
    public static function switchRootDomain()
    {
        if (!isset(self::$_baseDomain)) {
            self::$_baseDomain = $_SERVER['SERVER_NAME'];
        }
        $_SERVER['SERVER_NAME'] = self::$_baseDomain;
        //\Yii::$app->currentStore->init();
    }
}