<?php

namespace app\components\braintree;

use Yii;
use yii\base\Component;

class Manager extends Component
{
    /**
     * Whether sandbox mode is enabled
     * @var bool
     */
    public $sandbox = true;

    /**
     * ID of merchant account
     * @var string
     */
    public $merchantId;

    /**
     * Public API key
     * @var string
     */
    public $publicKey;

    /**
     * Private API key
     * @var string
     */
    public $privateKey;

    /**
     * Last error message
     * @var string
     */
    private $_lastErrorMessage;

    /**
     * Last API call information
     * @var mixed
     */
    private $_lastCallInfo;

    /**
     * @throws \Exception
     */
    public function init()
    {
        if (empty($this->publicKey)) {
            throw new \Exception('You should specify your public key.');
        }
        if (empty($this->privateKey)) {
            throw new \Exception('You should specify your  private key.');
        }
        if (empty($this->merchantId)) {
            throw new \Exception('You should specify your merchant ID.');
        }
        parent::init();
    }

    /**
     * Performs payment via braintree API.
     *
     * @param double $amount payment amount
     * @param string $ccNumber credit card number
     * @param int $ccExpMonth credit card expiration month
     * @param int $ccExpYear credit card expiration year
     * @param string $cvv credit card cvv code
     * @param string $name customer name
     * @param string $email customer email address
     *
     * @return bool whether operation has successfully completed
     */
    public function pay($amount, $ccNumber, $ccExpMonth, $ccExpYear, $cvv, $name, $email)
    {
        \Braintree_Configuration::environment($this->sandbox ? 'sandbox' : 'production');
        \Braintree_Configuration::merchantId($this->merchantId);
        \Braintree_Configuration::publicKey($this->publicKey);
        \Braintree_Configuration::privateKey($this->privateKey);

        try {
            $result = \Braintree_Transaction::sale(array(
                'amount' => $amount,
                'creditCard' => array(
                    'number' => $ccNumber,
                    'expirationMonth' => $ccExpMonth,
                    'expirationYear' => $ccExpYear,
                    'cvv' => $cvv
                ),
                'options' => array(
                    'submitForSettlement' => true
                ),
                'customer' => array(
                    'email' => $email,
                    'firstName' => $name
                )
            ));
        } catch (\Braintree_Exception_Authentication $e) {
            $this->_lastErrorMessage = 'Wrong Braintree authentication credentials.';
            $this->_lastCallInfo = [];
            return false;
        }

        if (!$result->success) {
            $this->_lastErrorMessage = $result->message;
        }
        $this->_lastCallInfo = $result;
        return (bool)$result->success;
    }

    /**
     * Returns braintree gateway's last error message
     *
     * @return string error message
     */
    public function getLastError()
    {
        return $this->_lastErrorMessage;
    }

    /**
     * Returns braintree gateway's last API call info
     *
     * @return [] last call details
     */
    public function getLastCallInfo()
    {
        return $this->_lastCallInfo;
    }
}