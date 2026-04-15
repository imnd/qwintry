<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 */
class PayForm extends Model
{
    public $balance_amount;

    public $cc_number;

    public $cc_holder;

    public $cc_exp_month;

    public $cc_exp_year;

    public $cvc;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['balance_amount', 'cc_number', 'cc_holder', 'cc_exp_month', 'cc_exp_year', 'cvc'], 'required'],
            [['cvc', 'cc_exp_year', 'cc_exp_month', 'cc_number'], 'integer'],
            [['balance_amount'], 'double'],
            ['cvc', 'match', 'pattern' => '@^\d\d\d$@', 'message' => Yii::t('app', 'CVC number must contain 3 digits!')],
            ['cc_number', 'match', 'pattern' => '@^\d{16}$@', 'message' => Yii::t('app', 'Card number must contain only 16 digits, no spaces!')],
            ['cc_holder', 'match', 'pattern' => '@^[A-Za-z\s]*$@',
                'message' => Yii::t('app', 'Name can only contain english letters!')],
            ['cc_exp_month', 'validateMonth']
        ];
    }

    public function validateMonth()
    {
        if ((date('Y') == $this->cc_exp_year) && (date('m') > $this->cc_exp_month)) {
            $this->addError('cc_exp_month', Yii::t('app', 'Your card is expired!'));
        }
    }

    public function attributeLabels()
    {
        return array(
            'balance_amount' => \Yii::t('app', 'Amount to add'),
            'cc_number' => \Yii::t('app', 'Card Number'),
            'cc_holder' => \Yii::t('app', 'Card Holder Name'),
            'cc_exp_month' => \Yii::t('app', 'Card Expiration Month'),
            'cc_exp_year' => \Yii::t('app', 'Card Expiration Year'),
            'cvc' => Yii::t('app', 'CVC'),
        );
    }

    public function getMonths()
    {
        for ($i = 1; $i < 13; $i++) {
            $result[$i] = $i;
        }
        return $result;
    }

    public function getYears()
    {
        $year = date('Y');
        $result = array($year => $year);
        for ($i = 1; $i < 11; $i++) {
            $result[$year + $i] = $year + $i;
        }
        return $result;
    }
}
