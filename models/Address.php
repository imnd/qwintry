<?php

namespace app\models;

use Yii;
use app\models\Logistics;

/**
 * This is the model class for table "address".
 */
class Address extends \yii\db\ActiveRecord
{
    const TYPE_OUTGOING = 'outgoing';
    const TYPE_SAVED = 'saved';

    public function availableTypes()
    {
        return [
            self::TYPE_SAVED => 'Saved',
            self::TYPE_OUTGOING => 'Outgoing',
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'address';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['userId', 'storeId'], 'integer'],
            [['userId'], 'required'],
            ['country', 'validateAddress'],
            ['email', 'email'],
            [['method', 'firstName', 'lastName', 'line1', 'zip', 'country', 'city'], 'required'],
            [['firstName', 'lastName', 'line1', 'line2', 'city', 'state'], 'string', 'max' => 120],
            [['patronymic'], 'string', 'max' => 60],
            [['zip'], 'string', 'max' => 16],
            [['country', 'passportCountry'], 'string', 'max' => 2],
            [['type', 'phone', 'passportNumber', 'passportIssueDate'], 'string', 'max' => 45],
            [['passportIssuerInfo'], 'string', 'max' => 255],
            ['method', 'in', 'range' => Logistics::getCarriers()]
        ];
    }

    public function validateAddress()
    {
        if ($this->method == Logistics::CARRIER_USPS) {
            $fields = ['line1', 'line2', 'city'];
            foreach ($fields as $field) {
                if (!preg_match("#^[a-zA-Z\d\!\@\#\$\%\^\&\*\s\,\.\:\;]*$#", $this->$field)) {
                    $onlyLatinMsg = Yii::t('app', 'Only English characters are allowed for USPS address!');
                    $this->addError($field, $onlyLatinMsg);
                }
            }
        }

        if ($this->method == Logistics::CARRIER_ECOPOST) {
            if ($this->country != 'RU') {
                $this->addError('country', Yii::t('app', 'Qwintry Ecopost is only available for delivery to Russia for now!'));
            }
        }

        if ($this->method == Logistics::CARRIER_QWAIR) {
            $fields = ['line1', 'line2'];
            foreach ($fields as $field) {
                if (preg_match("#[a-zA-Z]#", $this->$field)) {
                    $onlyRussianMsg = Yii::t('app', 'Only Russian characters are allowed for Qwintry Air address!');
                    $this->addError($field, $onlyRussianMsg);
                }
            }
        }
    }

    public function beforeValidate()
    {
        if (empty($this->storeId) && !empty($this->userId)) {
            $this->storeId = $this->user->store->id;
        }
        return parent::beforeValidate();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'firstName' => Yii::t('app', 'Firstname'),
            'lastName' => Yii::t('app', 'Lastname'),
            'patronymic' => Yii::t('app', 'Patronymic'),
            'line1' => Yii::t('app', 'Line1'),
            'line2' => Yii::t('app', 'Line2'),
            'zip' => Yii::t('app', 'Zip'),
            'city' => Yii::t('app', 'City'),
            'country' => Yii::t('app', 'Country'),
            'state' => Yii::t('app', 'State/Region'),
            'type' => Yii::t('app', 'Type'),
            'phone' => Yii::t('app', 'Phone'),
            'email' => Yii::t('app', 'Email'),
            'passportNumber' => Yii::t('app', 'Passport Number'),
            'passportIssueDate' => Yii::t('app', 'Passport Issue Date'),
            'passportIssuerInfo' => Yii::t('app', 'Passport Issuer Info'),
            'passportCountry' => Yii::t('app', 'Passport Country'),
            'userId' => Yii::t('app', 'User ID'),
            'storeId' => Yii::t('app', 'Store ID'),
            'method' => Yii::t('app', 'Delivery method'),

        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'userId']);
    }
}
