<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\PayForm;
use app\models\User;
use app\models\Transaction;

class PaymentManager extends Component
{
    /**
     * Returns payment gateway component instance with initialized parameters
     *
     * @param User $user user record
     *
     * @return \app\components\braintree\Manager
     */
    public function getPaymentGateway(User $user)
    {
        if (empty($user)) {
            return null;
        }
        $store = $user->store;
        if ($user->role != User::ROLE_CUSTOMER_ID || empty($store)) {
            return Yii::$app->braintree;
        } else {
            $config = [
                'sandbox' => (bool)$store->getSettingValue('braintree_test_mode')
            ];
            if ($config['sandbox']) {
                $config['merchantId'] = $store->getSettingValue('braintree_test_merchant_id');
                $config['publicKey'] = $store->getSettingValue('braintree_test_pub_key');
                $config['privateKey'] = $store->getSettingValue('braintree_test_api_key');
            } else {
                $config['merchantId'] = $store->getSettingValue('braintree_prod_merchant_id');
                $config['publicKey'] = $store->getSettingValue('braintree_prod_pub_key');
                $config['privateKey'] = $store->getSettingValue('braintree_prod_api_key');
            }
            return new \app\components\braintree\Manager($config);
        }
    }

    /**
     * Top up the store balance
     *
     * @param app\models\PayForm $model payment form
     *
     * @return condition of payment and balance if success and condition of payment and errors if
     */
    public function topUpBalance(PayForm $payForm)
    {
        $user = Yii::$app->user->identity;
        try {
            $braintree = $this->getPaymentGateway($user);
            $success = $braintree->pay(
                $payForm->balance_amount + $this->paymentFee($payForm->balance_amount),
                $payForm->cc_number,
                $payForm->cc_exp_month,
                $payForm->cc_exp_year,
                $payForm->cvc,
                $payForm->cc_holder,
                $user->email
            );

            if (!$success) {
                $payForm->addError('balance_amount', $braintree->getLastError());
                return false;
            }

            $transaction = new Transaction;
            $transaction->user_id = $user->id;
            $transaction->store_id = $user->store_id;
            $transaction->amount = $payForm->balance_amount;
            $transaction->note = 'Top up account balance';
            $transaction->info = $braintree->getLastCallInfo();
            if (!$transaction->save()) {
                throw new \Exception(var_export($transaction->getErrors(), 1));
            }
        } catch (\Exception $e) {
            //$payForm->addError('cc_number', $e->getMessage());
            $payForm->addError('cc_number', $e->getMessage()); //$braintree->getLastError());
            return false;
        }
        $this->_refreshIdentity($user);
        Yii::$app->session->addFlash(Yii::t('app', "Balance was topped up on {amount}", ['amount' => $payForm->balance_amount]));
        return true;
    }

    public function paymentFee($amount)
    {
        return round($amount * 0.03 + ($amount * 0.03 * 0.03) + 0.3, 2);
    }

    /**
     * Returns store balance
     *
     * @return double balance amount
     */
    public function getCurrentBalance(User $user)
    {
        return $user->store->balance;
    }

    /**
     * We need to refresh user model after transaction has changed balance.
     * After that we need to refresh identity data in the http session
     *
     * @param User $identity an identity instance
     *
     * @return void
     */
    private function _refreshIdentity(User $identity)
    {
        $identity->refresh();
        Yii::$app->user->switchIdentity($identity, 3600000);
    }
}