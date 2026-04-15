<?php

namespace tests\codeception\_pages;

use Yii;
use yii\codeception\BasePage;
use GuzzleHttp;

class Page extends BasePage
{
    private static $_baseUri;
    private static $_baseHttpHost;
    
    public static function switchSubdomain($subdomain)
    {
        //\Codeception\Module\Yii2;
        $activeModule = \Codeception\SuiteManager::$modules[\Codeception\SuiteManager::$actions['amOnPage']];
        if (!isset(self::$_baseUri) && isset($activeModule->guzzle)) {
            self::$_baseUri = $activeModule->guzzle->getBaseUrl();
        }
        if (isset($activeModule->guzzle)) {
            $uri = preg_replace('@(https?://)(.*)@', '$1' . $subdomain . '.$2', self::$_baseUri);
            $activeModule->client->setBaseUri($uri);
        }
        if (!isset(self::$_baseHttpHost) && isset($activeModule->client) && $activeModule->client instanceof \Codeception\Lib\Connector\Yii2) {
            self::$_baseHttpHost = $_SERVER['SERVER_NAME'];
        }
        if (isset($activeModule->client) && $activeModule->client instanceof \Codeception\Lib\Connector\Yii2) {
            $_SERVER['SERVER_NAME'] = $subdomain . '.' . self::$_baseHttpHost;
            $activeModule->client->setServerParameter('HTTP_HOST', $_SERVER['SERVER_NAME']);
            $activeModule->client->setServerParameter('SERVER_NAME', $_SERVER['SERVER_NAME']);
        }
    }
    
    public static function switchRootDomain()
    {
        $activeModule = \Codeception\SuiteManager::$modules[\Codeception\SuiteManager::$actions['amOnPage']];
        if (!isset(self::$_baseUri) && isset($activeModule->guzzle)) {
            self::$_baseUri = $activeModule->guzzle->getBaseUrl();
        }
        if (!isset(self::$_baseHttpHost) && isset($activeModule->client) && $activeModule->client instanceof \Codeception\Lib\Connector\Yii2) {
            self::$_baseHttpHost = $_SERVER['SERVER_NAME'];
        }
        if ($activeModule->client instanceof \Codeception\Lib\Connector\Yii2) {
            $activeModule->client->setServerParameter('HTTP_HOST', self::$_baseHttpHost);
            $activeModule->client->setServerParameter('SERVER_NAME', self::$_baseHttpHost);
            $_SERVER['SERVER_NAME'] = self::$_baseHttpHost;
        } else {
            $activeModule->client->setBaseUri(self::$_baseUri);
        }
    }
}