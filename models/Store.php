<?php

namespace app\models;

use Yii;
use \app\models\Incoming;
use \app\models\Outgoing;

/**
 * This is the model class for table "store".
 *
 * @property integer $id
 * @property string $domain
 * @property string $name
 * @property integer $customer_login
 */
class Store extends \yii\db\ActiveRecord
{
    public $incomingCount; // This variable is only used for admin gridview joins. For individual count() use getIncomingCount()
    public $outgoingCount; // This variable is only used for admin gridview joins. For individual count() use getOutgoingCount()
    public $customerCount; // This variable is only used for admin gridview joins. For individual count() use getCustomerCount()

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'store';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['domain', 'name', 'template_class'], 'required'],
            ['template_class', 'match', 'pattern' => '/^[a-z\d\-_]+$/'],
            [['domain'], 'string', 'max' => 100],
            [['name'], 'string', 'max' => 200]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'domain' => Yii::t('app', 'Domain'),
            'name' => Yii::t('app', 'Store name'),
        ];
    }

    public static function getCurrent()
    {
        $serverName = \Yii::$app->request->getServerName();
        if (empty($serverName)) {
            return null;
        }

        return self::findOne(['domain' => $serverName]);

    }

    public function getSettingsConfig()
    {
        return [
            'store_invoice_incoming_fee',
            'store_invoice_packing_sm',
            'store_invoice_packing_md',
            'store_invoice_packing_lg',
            'store_invoice_materials_sm',
            'store_invoice_materials_md',
            'store_invoice_materials_lg',
            'braintree_prod_merchant_id',
            'braintree_prod_pub_key',
            'braintree_prod_api_key',
            'braintree_test_merchant_id',
            'braintree_test_pub_key',
            'braintree_test_api_key',
            'braintree_test_mode',
            'sms_sender',
            'logistics_api_key',
            'webhook_url',
        ];
    }

    public function getSettingValue($var, $default = null)
    {
        $settings = unserialize($this->settings); // @TODO: add caching for effective multiple calls
        return isset($settings[$var]) ? $settings[$var] : $default;
    }

    public function getSettingsValues()
    {
        $settings = unserialize($this->settings); // @TODO: add caching for effective multiple calls
        $settingsConfig = $this->getSettingsConfig();
        foreach ($settingsConfig as $settingName) {
            if (!isset($settings[$settingName])) {
                $settings[$settingName] = '';
            }
        }
        return $settings;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExpectedIncoming()
    {
        return $this->hasMany(ExpectedIncoming::className(), ['store_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIncoming()
    {
        return $this->hasMany(Incoming::className(), ['store_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOutgoing()
    {
        return $this->hasMany(Outgoing::className(), ['store_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasMany(User::className(), ['store_id' => 'id']);
    }

    /**
     * @return string
     */
    public function getApiKey()
    {
        if (!$apiKey = $this->getSettingValue('logistics_api_key'))
            $apiKey = \Yii::$app->qwlogist->apiKey;

        return $apiKey;
    }
}
