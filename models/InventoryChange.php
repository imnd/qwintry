<?php

namespace app\models;

use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "inventory_change".
 *
 * @property string $inventory_id
 * @property integer $qty_change
 * @property string $create_time
 * @property string $update_time
 * @property string $user_id
 */
class InventoryChange extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => 'update_time',
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'inventory_change';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['inventory_id', 'qty_change', 'create_time', 'update_time', 'user_id'], 'integer']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'inventory_id' => Yii::t('app', 'Inventory ID'),
            'qty_change' => Yii::t('app', 'Qty Change'),
            'create_time' => Yii::t('app', 'Create Time'),
            'update_time' => Yii::t('app', 'Update Time'),
            'user_id' => Yii::t('app', 'User ID'),
        ];
    }

    public function getInventoryItem()
    {
        return $this->hasOne(Inventory::className(), ['id' => 'inventory_id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->qty_after = $this->inventoryItem->quantity + $this->qty_change;
                $this->inventoryItem->quantity = $this->qty_after;
                $this->inventoryItem->save();
            }

            return true;
        }

        return false;
    }


    /*public function afterSave($insert, $changedAttributes) {
        if ($insert) {
            $inventory = $this->inventoryItem;
            $inventory->quantity = $inventory->quantity + $this->qty_change;
            $inventory->save();
        }

        parent::afterSave($insert, $changedAttributes);
    }*/
}
