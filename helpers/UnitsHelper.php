<?php
namespace app\helpers;

class UnitsHelper
{
    private static $measures = [
        'imperial' => [
            'extent' => [
                'toFt' => 1,
                'toCm' => 30.48,
                'unit' => 'ft',
            ],
            'weight' => [
                'toLb' => 1,
                'toKg' => 0.4536,
                'unit' => 'lb',
            ],
        ],
        'metrical' => [
            'extent' => [
                'toFt' => 0.0328,
                'toCm' => 1,
                'unit' => 'cm',
            ],
            'weight' => [
                'toLb' => 2.2046,
                'toKg' => 1,
                'unit' => 'kg',
            ],
        ],
    ];
    private static $currencies = [
        'usd' => ['unit' => '$'],
        'eur' => ['unit' => '€'],
        'rub' => ['unit' => '₽'],
    ];

    /**
     * Returns label for $param in measurement system or currency
     * 
     * @param string $param
     * @return string
     */
    public static function getLabel($param, $toUpper=false)
    {
        if ($param==='currency') {
            $currency = self::_getCurrency();
            return $currency['unit'];
        }
        $system = self::_getSystem();
        $label = $system[$param]['unit'];
        if ($toUpper) {
            $label = strtoupper($label);
        }
        return $label;
    }

    /**
     * Converts extent from measurement system to feet
     * 
     * @param double $value
     * @return double
     */
    public static function toFt($value)
    {
        return self::_convertMeasure('extent', $value);
    }

    /**
     * Converts weight from measurement system to pounds
     * 
     * @param double $value
     * @return double
     */
    public static function toLb($value)
    {
        return self::_convertMeasure('weight', $value);
    }

    /**
     * Converts extent from measurement system to centimetres
     * 
     * @param double $value
     * @return double
     */
    public static function toCm($value)
    {
        return self::_convertMeasure('extent', $value);
    }

    /**
     * Converts weight from measurement system to kilos
     * 
     * @param double $value
     * @return double
     */
    public static function toKg($value)
    {
        return self::_convertMeasure('weight', $value);
    }

    /**
     * Converts value from one measurement system to another
     * 
     * @param string $param
     * @param double $value
     * @return double
     */
    private static function _convertMeasure($param, $value)
    {
        $method = debug_backtrace()[1]['function'];
        $system = self::_getSystem();
        $ratio = $system[$param][$method];
        return round($value * $ratio, 2);
    }

    private static function _getSystem()
    {
        $system = \Yii::$app->params['measureSystem'];
        if (!isset(self::$measures[$system])) {
            throw new \Exception("Measure system '$system' given in config/params.php isn`t exist");
        }
        return self::$measures[$system];
    }

    private static function _getCurrency()
    {
        $currency = \Yii::$app->params['currency'];
        if (!isset(self::$currencies[$currency])) {
            throw new \Exception("Currency '$currency' given in config/params.php isn`t exist");
        }
        return self::$currencies[$currency];
    }

    /**
     * Converts system currency to USD
     * 
     * @param double $value
     * @return double
     */
    public static function toUsd($value)
    {
        $currency = strtoupper(\Yii::$app->params['currency']);
        if ($currency==='USD') {
            return $value;
        }
        // Try to extract the $rate from the cache
        $cache = \Yii::$app->cache;
        $key = md5($value . $currency);
        if (false === $rate = $cache->get($key)) {
            // $rate is not in cache
            // Currency conversion service call
            $apiUrl = "https://query.yahooapis.com/v1/public/yql?q=select+*+from+yahoo.finance.xchange+where+pair+=+%22$currency" . 'USD%22&format=json&env=store%3A%2F%2Fdatatables.org%2Falltableswithkeys';
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $response = curl_exec($ch);
            curl_close($ch);
            // Extract rate
            $result = json_decode($response, true);
            $rate = $result['query']['results']['rate']['Rate'];
            if ($rate==='N/A') {
                throw new \Exception("Currency '$currency' given in config/params.php isn`t exist.");
            }
            // Save the value of $rate in the cache.
            $cache->set($key, $rate, 60 * 60 * 24);
        }
        // Calculate result
        return $rate * $value;
    }

    public static function lb2oz($lb)
    {
        return round($lb * 16);
    }
}
