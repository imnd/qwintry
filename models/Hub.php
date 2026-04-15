<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "hub".
 *
 * @property integer $id
 * @property string $name
 * @property string $code
 * @property string $addr_city
 * @property string $addr_zip
 * @property string $addr_state
 * @property integer $pickup
 * @property integer $consolidation
 * @property string $addr_country
 */
class Hub extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'hub';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['pickup', 'consolidation'], 'integer'],
            [['name', 'addr_city', 'addr_state'], 'string', 'max' => 255],
            [['code'], 'string', 'max' => 50],
            [['addr_zip'], 'string', 'max' => 7],
            [['addr_country'], 'string', 'max' => 2],
            [['code'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'code' => Yii::t('app', 'Code'),
            'addr_city' => Yii::t('app', 'Addr City'),
            'addr_zip' => Yii::t('app', 'Addr Zip'),
            'addr_state' => Yii::t('app', 'Addr State'),
            'pickup' => Yii::t('app', 'Pickup'),
            'consolidation' => Yii::t('app', 'Consolidation'),
            'addr_country' => Yii::t('app', 'Addr Country'),
        ];
    }
}
